<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include_once '../modules/variables.php';
include_once '../modules/header.php';
include_once '../modules/session1.php';
include_once '../modules/db_module.php';
session_start();

// Validate session
if (!isset($_SESSION['uid']) || $_REQUEST['uhash'] != session_id()) {
    header("location: ../logout.php");
    exit;
}
$uid = intval($_SESSION['uid']);

if (!isset($_REQUEST['sid']) || !is_numeric($_REQUEST['sid'])) {
    header("location: ../logout.php");
    exit;
}
$sid = intval($_REQUEST['sid']);

if (!isset($_REQUEST['pid']) || !is_numeric($_REQUEST['pid'])) {
    header("location: ../logout.php");
    exit;
}
$pid = intval($_REQUEST['pid']);

// Check domain ownership
$domainStmt = $con->prepare("SELECT * FROM sdomain WHERE id = ? AND admin_id = ?");
$domainStmt->bind_param("ii", $sid, $uid);
$domainStmt->execute();
$result = $domainStmt->get_result();

if ($result->num_rows !== 1) {
    header("location: ../logout.php");
    exit;
}
$_SESSION['sid'] = $sid;

// Get list of pages
$pageStmt = $con->prepare("SELECT id, page_title FROM pages WHERE admin_id = ? AND site_id = ? AND is_deleted = 'no' ORDER BY id ASC");
$pageStmt->bind_param("ii", $uid, $sid);
$pageStmt->execute();
$pagesResult = $pageStmt->get_result();
$pages = [];
while ($row = $pagesResult->fetch_assoc()) {
    $pages[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>ExtraGo Bootstrap 5 Editor</title>
  <base href="">
  <link href="https://unpkg.com/grapesjs/dist/css/grapes.min.css" rel="stylesheet"/>
  <script src="https://unpkg.com/grapesjs"></script>
  <script src="https://unpkg.com/grapesjs-blocks-bootstrap5"></script>
  <style>
    body, html { margin: 0; height: 100%; font-family: sans-serif; }
    #gjs { height: 90vh; border: 1px solid #ccc; }
    #controls {
      padding: 10px;
      background: #f8f9fa;
      display: flex;
      align-items: center;
      gap: 10px;
      border-bottom: 1px solid #ccc;
    }
    #saveBtn, #newPageBtn, #assetsBtn, #rawLoadBtn {
      padding: 8px 16px;
      font-size: 14px;
      background-color: #0d6efd;
      color: #fff;
      border: none;
      cursor: pointer;
    }
    #saveBtn:hover, #newPageBtn:hover, #assetsBtn:hover, #rawLoadBtn:hover {
      background-color: black;
    }
    #pageSelect {
      padding: 6px;
      font-size: 14px;
    }
    #autoSaveNotice {
      font-size: 12px;
      color: #888;
    }
  </style>
</head>
<body>

<?php
// Assume $pages, $pid, $sid are already initialized from server logic
$uhash = session_id();
?>

<div id="controls">
  <button id="saveBtn">💾 Save</button>
  <button id="newPageBtn">➕ New Page</button>
  <button id="assetsBtn">Assets</button>
  <button id="rawLoadBtn">🔄 Raw Load</button>

  <label for="pageSelect"><strong>Page:</strong></label>
  <select id="pageSelect">
    <?php foreach ($pages as $p): ?>
      <option value="<?= $p['id'] ?>" <?= $p['id'] == $pid ? 'selected' : '' ?>>
        <?= htmlspecialchars($p['page_title']) ?>
      </option>
    <?php endforeach; ?>
  </select>
  <span id="autoSaveNotice">(Auto-saves every 1 min)</span>
</div>

<div id="gjs"></div>

<script>
const editor = grapesjs.init({
  container: '#gjs',
  height: '100%',
  fromElement: false,
  storageManager: false,
  plugins: ['grapesjs-blocks-bootstrap5'],
});

// Session & Page data
const uhash = '<?= $uhash ?>';
const sid = '<?= $sid ?>';
let pid = '<?= $pid ?>';



function loadPageContentRaw(pageId) {
  fetch(`load.php?uhash=${uhash}&sid=${sid}&pid=${pageId}`)
    .then(res => res.json())
    .then(data => {
      if (data.success !== false) {
        editor.setComponents(data.html || '');
        editor.setStyle(data.css || '');

        // Do NOT inject head_code
        console.log("Raw page loaded without injecting head content.");
      } else {
        alert("Failed to load content: " + (data.message || "Unknown error"));
      }
    });
}





function loadPageContent(pageId) {
  fetch(`load.php?uhash=${uhash}&sid=${sid}&pid=${pageId}`)
    .then(res => res.json())
    .then(data => {
      if (data.success !== false) {
        editor.setComponents(data.html || '');
        editor.setStyle(data.css || '');

        // Inject head_code into iframe
        setTimeout(() => {
          const iframe = document.querySelector('#gjs iframe');
          if (iframe && iframe.contentDocument) {
            const iframeHead = iframe.contentDocument.head;

            // Clean old head code
            const old = iframeHead.querySelectorAll('[data-head-dynamic]');
            old.forEach(el => el.remove());

            // Add base tag for new tab links
            if (!iframeHead.querySelector('base')) {
              const base = document.createElement('base');
              base.setAttribute('target', '_blank');
              iframeHead.prepend(base);
            }

            // Inject new head_code
            if (data.head_code) {
              const tempDiv = document.createElement('div');
              tempDiv.innerHTML = data.head_code;

              [...tempDiv.children].forEach(node => {
                node.setAttribute('data-head-dynamic', '1');
                iframeHead.appendChild(node);
              });
            }
          }
        }, 1000);
      } else {
        alert("Failed to load content: " + (data.message || "Unknown error"));
      }
    });
}
loadPageContent(pid);

// Save content to backend
function saveContent(showAlert = true) {
  const html = editor.getHtml();
  const css = editor.getCss();

  fetch('save.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `html=${encodeURIComponent(html)}&css=${encodeURIComponent(css)}&uhash=${uhash}&sid=${sid}&pid=${pid}`
  })
  .then(res => res.json())
  .then(response => {
    if (showAlert) alert(response.message || "Saved.");
  })
  .catch(err => {
    if (showAlert) alert("Error saving: " + err.message);
  });
}

// Auto-save every 60s
setInterval(() => saveContent(false), 60000);
document.getElementById('saveBtn').addEventListener('click', () => saveContent(true));

// Switch page
document.getElementById('pageSelect').addEventListener('change', function () {
  const selectedPid = this.value;
  const newUrl = new URL(window.location.href);
  newUrl.searchParams.set('pid', selectedPid);
  window.location.href = newUrl.toString();
});

// Create new page
document.getElementById('newPageBtn').addEventListener('click', function () {
  const pageName = prompt("Enter new page name:");
  if (pageName && pageName.trim().length > 0) {
    fetch('create_page.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: `name=${encodeURIComponent(pageName)}&uhash=${uhash}&sid=${sid}`
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        const newUrl = new URL(window.location.href);
        newUrl.searchParams.set('pid', data.pid);
        window.location.href = newUrl.toString();
      } else {
        alert("Failed to create page.");
      }
    });
  }
});

// Load assets from backend with GET params
function loadAssets() {
  fetch(`assets.php?uhash=${uhash}&sid=${sid}&pid=${pid}`)
    .then(res => res.json())
    .then(images => {
      editor.AssetManager.getAll().reset();
      editor.AssetManager.add(images);
    });
}

// Upload asset when AssetManager is opened
editor.on('asset:open', () => {
  const am = editor.AssetManager;
  const modalBody = document.querySelector('.gjs-am-assets-cont');

  if (!modalBody.querySelector('#gjs-upload-input')) {
    const input = document.createElement('input');
    input.type = 'file';
    input.accept = 'image/*';
    input.id = 'gjs-upload-input';
    input.style.margin = '10px 0';
    input.style.display = 'block';

    input.addEventListener('change', async () => {
      const file = input.files[0];
      if (!file) return;

      const formData = new FormData();
      formData.append('file', file);
      formData.append('uhash', uhash);
      formData.append('sid', sid);
      formData.append('pid', pid);

      const res = await fetch('upload.php', {
        method: 'POST',
        body: formData
      });

      const data = await res.json();
      if (data.success && data.src) {
        loadAssets(); // Reload assets after upload
      } else {
        alert(data.message || 'Upload failed');
      }
    });

    modalBody.prepend(input);
  }
});

document.getElementById('rawLoadBtn').addEventListener('click', () => {
  loadPageContentRaw(pid);
});

// Open Asset Manager
document.getElementById('assetsBtn').addEventListener('click', () => {
  editor.runCommand('open-assets');
});

editor.on('asset:select', (asset) => {
  const selected = editor.getSelected();

  if (selected && selected.is('image')) {
    selected.set('src', asset.get('src'));
  } else {
    alert('Please select an image element first!');
  }
});


editor.on('component:dblclick', (component) => {
  if (component.is('image')) {
    editor.AssetManager.open();
  }
});




// Initial load
loadAssets();
</script>

</body>
</html>
