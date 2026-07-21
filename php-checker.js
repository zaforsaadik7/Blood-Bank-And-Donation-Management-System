const { exec } = require('child_process');

function checkPHPInstallation() {
  return new Promise((resolve, reject) => {
    exec('php -v', (error, stdout, stderr) => {
      if (error) {
        reject('PHP is not installed or not accessible');
        return;
      }
      resolve(stdout);
    });
  });
}

module.exports = { checkPHPInstallation }; 