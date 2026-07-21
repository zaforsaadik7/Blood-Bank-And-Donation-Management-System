const { app, BrowserWindow } = require('electron');
const path = require('path');
const { spawn } = require('child_process');
const documentRoot = 'C:/xampp/htdocs/Blood-Bank-And-Donation-Management-System-master_ORIGINAL - Copy - Copy';
let phpServer;

function startPHPServer() {
  // Use the correct PHP path based on your system
  let phpPath;
  
  if (process.platform === 'win32') {
    // Windows path (adjust according to your XAMPP installation)
    phpPath = 'C:\\xampp\\php\\php.exe';
  } else {
    // Mac/Linux path (usually this works if PHP is in system PATH)
    phpPath = '/usr/bin/php';
  }

  // Check if PHP file exists
  if (!require('fs').existsSync(phpPath)) {
    console.error(`PHP not found at: ${phpPath}`);
    throw new Error('PHP executable not found. Please install PHP or correct the path.');
  }

  phpServer = spawn(phpPath, [
    '-S', 
    'localhost:8080',
    '-t',
    documentRoot
  ]);

  phpServer.stdout.on('data', (data) => {
    console.log(`PHP Server: ${data}`);
  });

  phpServer.stderr.on('data', (data) => {
    console.error(`PHP Server Error: ${data}`);
  });
}

function createWindow() {
  const win = new BrowserWindow({
    width: 1200,
    height: 800,
    icon: path.join(__dirname, 'assets/blood.ico'),
    webPreferences: {
      nodeIntegration: true,
      contextIsolation: false
    }
  });

  // Wait a bit for PHP server to start
  setTimeout(() => {
    win.loadURL('http://localhost:8080/home.php');
  }, 1000);

  // Open DevTools in development
  if (process.env.NODE_ENV === 'development') {
    win.webContents.openDevTools();
  }
}

app.whenReady().then(() => {
  startPHPServer();
  createWindow();

  app.on('activate', () => {
    if (BrowserWindow.getAllWindows().length === 0) {
      createWindow();
    }
  });
});

app.on('window-all-closed', () => {
  if (phpServer) {
    phpServer.kill();
  }
  if (process.platform !== 'darwin') {
    app.quit();
  }
});

app.on('quit', () => {
  if (phpServer) {
    phpServer.kill();
  }
}); 