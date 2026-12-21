// @vitest-environment jsdom
// DOMPurify necesita createHTMLDocument y un DOMParser real para sanear.
// happy-dom no lo ofrece (lanza al intentar el fallback de iframe), por lo que
// estos tests de XSS viven en un archivo dedicado con entorno jsdom.
import { describe, it, expect } from "vitest";
import { MarkdownToHtml } from "./markdown.js";

// Convierte el wrapper <html><head></head><body>…</body></html> que produce
// _toHtmlTables en el innerHTML del body para aserciones concisas.
function body(html) {
  const doc = new DOMParser().parseFromString(html, "text/html");
  return doc.body.innerHTML;
}

// El pipeline completo de MarkdownToHtml termina en sanitizeHtml(html)
// (DOMPurify, WHOLE_DOCUMENT:true) antes de entregarse a v-html. Estos tests
// verifican que los vectores XSS clásicos quedan eliminados.
describe("saneo XSS en MarkdownToHtml (dompurify)", () => {
  const htmlOf = (md) => body(MarkdownToHtml(md));

  it("elimina <script>", () => {
    const h = htmlOf("<script>alert(1)</script>hola");
    expect(h).not.toContain("<script");
  });

  it("elimina atributos on* de img", () => {
    const h = htmlOf("<img src='x.jpg' onerror='alert(1)'>");
    expect(h).not.toContain("onerror");
    expect(h).toContain("<img");
  });

  it("elimina href=javascript:", () => {
    const h = htmlOf("[x](javascript:alert(1))");
    expect(h).not.toContain("javascript:");
  });

  it("elimina iframe/object/embed", () => {
    const h = htmlOf("<iframe src='https://evil.example'></iframe>");
    expect(h).not.toContain("iframe");
  });

  it("sigue conservando style e img legitimos", () => {
    const h = htmlOf("![alt](x.jpg){width=200px,height=90px}");
    expect(h).toContain('style="text-align: center"');
    expect(h).toContain('width="200px"');
    expect(h).toContain('height="90px"');
  });
});