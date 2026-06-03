import fs from "fs";
import path from "path";

// Main compiler engine mimicking the server include pre-processing
function renderPhpFile(filePath) {
  if (!fs.existsSync(filePath)) {
    return `<h1>404 - Not Found</h1><p>The file ${path.basename(filePath)} does not exist.</p>`;
  }

  let content = fs.readFileSync(filePath, "utf-8");

  // Regex to match standard PHP includes: <?php include 'file.php'; ?> etc.
  const includeRegex = /<\?php\s+(?:include|include_once|require|require_once)\s*\(?\s*['"]([^'"]+)['"]\s*\)?\s*;\s*\?>/g;

  let match;
  while ((match = includeRegex.exec(content)) !== null) {
    const includeFileName = match[1];
    const includeFilePath = path.join(path.dirname(filePath), includeFileName);
    
    if (fs.existsSync(includeFilePath)) {
      const includeContent = renderPhpFile(includeFilePath);
      content = content.replace(match[0], includeContent);
    } else {
      content = content.replace(match[0], `<!-- [PHP Include Error] ${includeFileName} not found -->`);
    }
    includeRegex.lastIndex = 0;
  }

  // Strip php brackets and general labels
  content = content.replace(/<\?php[\s\S]*?\?>/g, "");

  return content;
}

const pages = [
  { src: "index.php", dest: "index.html" },
  { src: "about.php", dest: "about.html" },
  { src: "products.php", dest: "products.html" },
  { src: "contact.php", dest: "contact.html" }
];

console.log("[Fresh Veg Compiler] Starting build of static compilation layout...");

// Compile standard pages
pages.forEach(page => {
  const srcPath = path.join(process.cwd(), page.src);
  const destPath = path.join(process.cwd(), page.dest);
  console.log(`Compiling ${page.src} -> ${page.dest}...`);
  const html = renderPhpFile(srcPath);
  fs.writeFileSync(destPath, html, "utf-8");
});

// Compile dynamic Order wrapper page
const tempOrderPhp = path.join(process.cwd(), "temp_order_build.php");
const orderContent = `<?php include 'navbar.php'; ?>
<main class="py-32 bg-organic-glow min-h-[70vh] flex items-center justify-center">
  <div class="text-center space-y-4 max-w-md mx-auto p-6 bg-white/60 backdrop-blur-md border border-stone-200/50 rounded-3xl shadow-xl animate-float-1">
    <div class="w-12 h-12 border-4 border-primary border-t-limeFresh rounded-full animate-spin mx-auto"></div>
    <h2 class="text-xl font-bold text-primary-dark">Launching Fresh Veg Checkout...</h2>
    <p class="text-xs text-stone-500 leading-relaxed">Processing selected item parameters... The secure WhatsApp Order dispatch form is opening immediately on your screen.</p>
  </div>
</main>
<?php include 'footer.php'; ?>`;

fs.writeFileSync(tempOrderPhp, orderContent, "utf-8");
const orderHtml = renderPhpFile(tempOrderPhp);
fs.writeFileSync(path.join(process.cwd(), "order.html"), orderHtml, "utf-8");
try {
  fs.unlinkSync(tempOrderPhp);
} catch (e) {}

console.log("[Fresh Veg Compiler] Successfully compiled all pages to production-ready static HTML assets!");
