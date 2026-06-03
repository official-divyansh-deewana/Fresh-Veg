import express from "express";
import path from "path";
import fs from "fs";

const app = express();
const PORT = 3000;

// Helper to recursively parse PHP includes and render the final HTML
function renderPhpFile(filePath: string): string {
  if (!fs.existsSync(filePath)) {
    return `<h1>404 - Not Found</h1><p>The file ${path.basename(filePath)} does not exist.</p>`;
  }

  let content = fs.readFileSync(filePath, "utf-8");

  // Regex to match standard PHP includes: <?php include 'file.php'; ?> or <?php include("file.php"); ?>
  const includeRegex = /<\?php\s+(?:include|include_once|require|require_once)\s*\(?\s*['"]([^'"]+)['"]\s*\)?\s*;\s*\?>/g;

  let match;
  // Use a loop to replace all matches recursively
  while ((match = includeRegex.exec(content)) !== null) {
    const includeFileName = match[1];
    const includeFilePath = path.join(path.dirname(filePath), includeFileName);
    
    if (fs.existsSync(includeFilePath)) {
      // Recursively render included file in case it has includes too
      const includeContent = renderPhpFile(includeFilePath);
      content = content.replace(match[0], includeContent);
    } else {
      content = content.replace(match[0], `<!-- [PHP Include Error] ${includeFileName} not found -->`);
    }
    // Reset regex search index since content changed length
    includeRegex.lastIndex = 0;
  }

  // Remove other simple PHP remarks/tags that might be bare, to keep HTML clean in the browser
  content = content.replace(/<\?php[\s\S]*?\?>/g, "");

  return content;
}

// Serve static elements
app.use(express.static(path.join(process.cwd())));

// Serve custom CSS and JS cleanly
app.get("/style.css", (req, res) => {
  res.sendFile(path.join(process.cwd(), "style.css"));
});

app.get("/script.js", (req, res) => {
  res.sendFile(path.join(process.cwd(), "script.js"));
});

// Custom Checkout Standalone Route
app.get(["/order", "/order.php"], (req, res) => {
  const tempPath = path.join(process.cwd(), "temp_order_wrapper.php");
  const fallbackHtml = `<?php include 'navbar.php'; ?>
<main class="py-32 bg-organic-glow min-h-[70vh] flex items-center justify-center">
  <div class="text-center space-y-4 max-w-md mx-auto p-6 bg-white/60 backdrop-blur-md border border-stone-200/50 rounded-3xl shadow-xl animate-float-1">
    <div class="w-12 h-12 border-4 border-primary border-t-limeFresh rounded-full animate-spin mx-auto"></div>
    <h2 class="text-xl font-bold text-primary-dark">Launching Fresh Veg Checkout...</h2>
    <p class="text-xs text-stone-500 leading-relaxed">Processing selected item parameters... The secure WhatsApp Order dispatch form is opening immediately on your screen.</p>
  </div>
</main>
<?php include 'footer.php'; ?>`;
  
  fs.writeFileSync(tempPath, fallbackHtml, "utf-8");
  const rendered = renderPhpFile(tempPath);
  try {
    fs.unlinkSync(tempPath);
  } catch (e) {}
  
  res.setHeader("Content-Type", "text/html; charset=utf-8");
  res.send(rendered);
});

// Primary PHP Router
app.get("/", (req, res) => {
  const indexPage = path.join(process.cwd(), "index.php");
  res.setHeader("Content-Type", "text/html; charset=utf-8");
  res.send(renderPhpFile(indexPage));
});

app.get("/:page.php", (req, res) => {
  const pageName = req.params.page;
  const pagePath = path.join(process.cwd(), `${pageName}.php`);
  res.setHeader("Content-Type", "text/html; charset=utf-8");
  res.send(renderPhpFile(pagePath));
});

// Clean URLs (e.g., /products -> /products.php)
app.get("/:page", (req, res, next) => {
  const pageName = req.params.page;
  
  // Allow normal file downloads or asset loading to pass through
  if (pageName.includes(".")) {
    return next();
  }

  const pagePath = path.join(process.cwd(), `${pageName}.php`);
  if (fs.existsSync(pagePath)) {
    res.setHeader("Content-Type", "text/html; charset=utf-8");
    return res.send(renderPhpFile(pagePath));
  }
  next();
});

// Handle 404
app.use((req, res) => {
  res.status(404).send("<h1>404 - Page Not Found</h1><p>Fresh Veg could not find this page.</p>");
});

app.listen(PORT, "0.0.0.0", () => {
  console.log(`[Fresh Veg] Dev server running at http://0.0.0.0:${PORT}`);
});
