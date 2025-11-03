const { JSDOM } = require('jsdom');
const fs = require('fs');

(async () => {
  // load auth.js
  const authSrc = fs.readFileSync('js/auth.js', 'utf8');

  // create a simple HTML that contains the form fields used by the script
  const html = `<!doctype html><html><head></head><body>
    <form id="registerForm">
      <input id="firstName" />
      <input id="lastName" />
      <input id="registerEmail" />
      <input id="username" />
      <div class="mb-3">
        <div class="input-group">
          <input type="password" id="registerPassword" />
        </div>
      </div>
      <div class="mb-3">
        <div class="input-group">
          <input type="password" id="confirmPassword" />
        </div>
      </div>
      <div id="registerFeedback"></div>
    </form>
  </body></html>`;

  const dom = new JSDOM(html, { runScripts: 'dangerously', resources: 'usable' });
  const { window } = dom;
  const { document } = window;

  // inject jQuery into the window
  const jQuery = require('jquery');
  window.$ = jQuery(window);
  window.jQuery = window.$;

  // Prepare auth script by converting $(document).ready(...) to immediate-invoked wrapper
  let modified = authSrc.replace("$(document).ready(function() {", "(function() {");
  // Replace the final closing '});' that ends the ready wrapper with '})();' - crude but works for this file
  modified = modified.replace(/\n\s*\}\);\s*$/m, '\n})();');

  // Evaluate the modified script in the window context
  const vm = require('vm');
  const script = new vm.Script(modified, { filename: 'auth.js' });
  const context = vm.createContext(window);
  script.runInContext(context);

  // helper to trigger input events
  function triggerInput(el) {
    const ev = new window.Event('input', { bubbles: true });
    el.dispatchEvent(ev);
  }

  const $ = window.$;
  const $pw = $('#registerPassword');
  const $confirm = $('#confirmPassword');

  // Test 1: set password then a non-matching confirm
  $pw.val('Abc12345!');
  triggerInput($pw[0]);
  $confirm.val('different');
  triggerInput($confirm[0]);

  console.log('After non-matching confirm:');
  console.log('confirm classes:', $confirm.attr('class'));
  console.log('invalid-feedback exists?:', $confirm.next('.invalid-feedback').length > 0);

  // Test 2: change confirm to match
  $confirm.val('Abc12345!');
  triggerInput($confirm[0]);

  console.log('After matching confirm:');
  console.log('confirm classes:', $confirm.attr('class'));
  console.log('invalid-feedback exists?:', $confirm.next('.invalid-feedback').length > 0);

  // Test 3: type in password to differ again
  $pw.val('Newpass1!');
  triggerInput($pw[0]);

  console.log('After changing password (should make confirm invalid):');
  console.log('confirm classes:', $confirm.attr('class'));
  console.log('invalid-feedback exists?:', $confirm.next('.invalid-feedback').length > 0);

})();
