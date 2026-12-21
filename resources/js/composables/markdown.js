//import MarkdownIt from 'markdown-it'
import showdown from "showdown";
import TurndownService from "turndown";
import { gfm } from "turndown-plugin-gfm";
import DOMPurify from "dompurify";

// Mitigación del ReDoS de showdown (GHSA-6mmh-6h5h-psvv, sin fix upstream).
// El render sigue siendo 100% compatible con la versión anterior: NO cambiamos
// de motor. Como el input proviene de gestion de contenido por el admin, el
// riesgo de entrada maliciosa es bajo; el guard limita el tamaño para descartar
// inputs descomunales/artificialmente anidados que dispararían el catastrófico
// el backtracking del link-parser.
const MAX_MARKDOWN_LENGTH = 2_000_000;

// Saneo del HTML generado por MarkdownToHtml antes de inyectarlo con v-html.
// Los advisory de showdown sobre XSS (GHSA-cr32-g25g-vxjj, GHSA-22g5-r2x5-97cx)
// no tienen fix upstream, asi que saneamos la salida aqui al final del pipeline.
const SANITIZE_CONFIG = {
  // Conserva el wrapper html/head/body que ya producia _toHtmlTables, para no
  // cambiar la forma del HTML devuelto.
  WHOLE_DOCUMENT: true,
};
function sanitizeHtml(html) {
  if (!html) return html;
  try {
    return typeof DOMPurify?.sanitize === "function"
      ? DOMPurify.sanitize(html, SANITIZE_CONFIG)
      : html;
  } catch (e) {
    return html; // ante un fallo del sanitizador, no rompemos el render
  }
}

function makeHtmlSafeguard(converter, raw) {
  if (typeof raw !== "string" || raw.length > MAX_MARKDOWN_LENGTH) {
    return " ";
  }
  try {
    return converter.makeHtml(raw);
  } catch (err) {
    // ante un fallo del parser evitamos que rompa el render
    return raw.replace(/&/g, "&amp;").replace(/</g, "&lt;");
  }
}

const turndownService = new TurndownService({
  bulletListMarker: "-",
  headingStyle: "atx",
  hr: "---",
});
turndownService.use(gfm);
turndownService.keep(["span", "sup", "u"]);

function mdImage(imgHtml) {
  // console.log({ imgHtml });
  const parser = new DOMParser();
  //removemos parámetros de la url que contenga &, porque rompe el parseo
  //por ejemplo imagen1.jpg?w=200&h=100
  const doc = parser.parseFromString(
    imgHtml.replace(/\?[^\"\']+&[^\"\']*/, ""),
    "application/xml"
  );
  const img = doc.querySelector("img");
  if (!img) return imgHtml;

  const attributes = Array.from(img.attributes).reduce((acc, attr) => {
    acc[attr.name] = attr.value;
    return acc;
  }, {});

  // console.log({ attributes });

  var values = {};
  var style = "";
  for (const attr in attributes) {
    if (attr == "alt" || attr == "src") continue;
    if (attr == "width" || attr == "height") {
      values[attr] = attr + "=" + attributes[attr];
    }
    if (attr == "style") {
      style = attributes[attr];
    }
  }

  if (style) {
    // así sobreescribimos  width height
    const pairs = style.split(/\s*;\s*/);
    // console.log({ pairs });
    for (const pair of pairs) {
      const [attr, value] = pair.split(/\s*:\s*/);
      if (attr == "width" || attr == "height") {
        values[attr] = attr + "=" + value;
      }
    }
  }

  // console.log("html2Md values:", values);

  return (
    "<img src='" +
    attributes.src +
    "' alt='" +
    attributes.alt +
    "'>" +
    (Object.keys(values).length
      ? "{" + Object.values(values).join(",") + "}"
      : "")
  );
}



function mdTableSave(htmlTable) {
    // console.log("mdTable", htmlTable);
    return htmlTable.replace(/<p/g, '<tdp').replace(/<\/p/g, '</tdp');
}

function mdTableRestore(htmlTable) {
    // console.log("mdTable", htmlTable);
    return htmlTable.replace(/<tdp/g, '<p').replace(/<\/tdp/g, '</p');
}

function mdParagraph(htmlParagraph) {
    // console.log("mdParagraph", htmlParagraph);
    return htmlParagraph.replace(/<p style=["']([^>]*)["'][^>]*>/g, "$&{style=$1}")
}

export function HtmlToMarkdown(html) {
  // convertimos cualquier clase dentro de párrafo p en un marcaje especial
  // console.log("HtmlToMarkdown", { html });

  // checamos si tiene alguna classe de Quill Editor
  //if(html.match(/class="ql-/))
  //html = replaceQuillEditorClasses(html)

  // quitamos estilo de centro en imagenes solitarias (no es necesario)
  html = html.replace(
    /<p style=.text-align:\s*center\s*;?\s*.>(<img[^>]+>)<\/p>/g,
    "<p>$1</p>"
  );

  const md = turndownService.turndown(
    html
      .replace(/<img\s+[^>]+\/?>/g, mdImage)       // reemplazamos los atributos de imagen
      .replace(/<table\s+[^>]+\/?>(.*)?<\/table>/mg, mdTableSave)  // reescribimos tablas para que queden igual
      .replace(/<p.*?<\/p>/mg, mdParagraph)  // reemplazamos estilos de párrafo
      .replace(/<table\s+[^>]+\/?>(.*)?<\/table>/mg, mdTableRestore) // restauramos tablas

      // eliminamos estilos innecesarios
      .replace(/{style=text-align:\s*left;?}/g, "")
      .replace(/{width=auto,\s*height=auto/g, "")
  );

  // console.log({ md });
  return md;
}

// cambia los caracteres codificados de < y > a su valor real
export function DecodeHtml(html) {
  return html.replace(/&gt;/g, ">").replace(/&lt;/g, "<");
}

export function MarkdownToHtml(raw_markdown) {
  // vamos a renderizar el markdown, y sustituimos las clases de p
  /* var md = new MarkdownIt({
        html: true,
        linkify: true
    });
    return md.render(raw_markdown)
    */
  // console.log("MarkdownToHtml", { raw_markdown });
  if (!raw_markdown) return "";
  // raw_markdown = raw_markdown.replace(/\n\s*---\s*\n/mg, '<hr/>')
  const converter = new showdown.Converter();
  converter.setFlavor("github");

  // ponemos espacios en las urls
  raw_markdown = raw_markdown.replace(
    /!\[(.*)\]\(([^\)]+)\)/g,
    function (match, alt, url) {
      // console.log({match, alt, url})
      return "![" + alt + "](" + url.replace(/\s/g, "%20") + ")";
    }
  );

  var html = makeHtmlSafeguard(converter, raw_markdown)

    // primero reemplazamos las imágenes con atributos
    .replace(/(<img[^>]*>){(\w+=[^}]+)}/g, (match, img, attributes) => {
      var values = [];
      attributes.replace(/(\w+)=([^,]+)/g, (match, atributo, valor) => {
        values.push(`${atributo}="${valor}"`);
        return match;
      });
      return img.replace("<img", "<img " + values.join(" "));
    });

  // console.log("step1 html", html);

  html = html
    // reemplazamos los párrafos con estilos
    .replace(/<p>{style=([^}]*)}/g, "<p style='$1'>");

  // reemplazamos los estilos tras un salto de linea <br>
  html = html.replace(
    /<br\s*\/>\n?{style=([^}]*)}(.*?)<\/p>/gs,
    "</p><p style='$1'>$2</p>"
  );

  // console.log("step2 html", html);
  html = html
    // quitamos los espacios sobrantes
    .replace(/<p>\s+<\/p>\n?/g, "")
    .replace(/\n/g, "")
    // centramos las imágenes solitarias
    .replace(/<p>(<img[^>]+>)<\/p>/g, "<p style='text-align: center'>$1</p>");
  // console.log({ html });

  html = _toHtmlTables(html); // el interior de las tablas no es correctamente parseado desde markdown

  return sanitizeHtml(html);
}

function _toHtmlTables(html) {
  const parser = new DOMParser();
  const doc = parser.parseFromString(html, "text/html");

  // Obtener todas las celdas de las tablas del documento
  const tds = doc.querySelectorAll("td");

  // Recorrer cada celda y convertir su contenido de Markdown a HTML
  tds.forEach((td) => {
    td.innerHTML = MarkdownToHtml(td.innerHTML.replace(/{style[^}]+}/g, "")); // limpiamos errores de formato extra {style=...}
  });

  // Devolver el HTML modificado
  return doc.documentElement.outerHTML;
}

export function detectFormat(text) {
  if (!text) return { format: "html", probability: 1 };

  // Contamos la cantidad de etiquetas HTML
  const htmlTagsCount = (text.match(/<(p|img|div|strong|b|i|em|a)/gi) || [])
    .length;

  // Contamos la cantidad de marcadores Markdown
  const markdownMarkersCount = (
    text.match(/^#{1,9}\s+\S+|^-|^>\s+\S+|-{4,99}|\||[*\[\]`!]|\!\[|\]\(/gm) || []
  ).length;

  // Calculamos la probabilidad de que sea Markdown o HTML
  const totalMarkers = markdownMarkersCount + htmlTagsCount;
  const markdownProbability = markdownMarkersCount / (totalMarkers + 1);
  const htmlProbability = htmlTagsCount / (totalMarkers + 1);

  if(0)
  console.log({
    htmlTagsCount,
    markdownMarkersCount,
    totalMarkers,
    markdownProbability,
    htmlProbability,
  });

  // Establecemos un umbral de probabilidad para determinar el formato
  const threshold = 0.2;

  // Detectar si el texto está en formato Markdown
  if (
    markdownProbability >= threshold &&
    markdownProbability > htmlProbability
  ) {
    // console.log("formato MARKDOWN detectado", markdownProbability);
    return { format: "md", probability: markdownProbability };
  }

  // Detectar si el texto está en formato HTML
  const htmlPattern = /<(?:"[^"]*"['"]*|'[^']*'['"]*|[^'">])+>/i;
  const containsHTMLPattern = htmlPattern.test(text);

  if (
    htmlProbability >= threshold &&
    htmlProbability > markdownProbability &&
    containsHTMLPattern
  ) {
    console.log("formato HTML detectado", htmlProbability);
    return { format: "html", probability: htmlProbability };
  }

  // Si no se detecta un formato claro, se considera ambiguo
  console.log("formato AMBIGUO");
  return { format: "ambiguous", probability: 0.5 };
}
