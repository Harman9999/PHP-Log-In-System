const phoneInput = document.getElementById("phoneNumber");
const passInput = document.getElementById("userPass");
const passInputCon = document.getElementById("userPassCon");
const showEye = document.getElementById("showPass");
const hideEye = document.getElementById("hidePass");
const showHideBtn = document.getElementById("hideShowPass");



showHideBtn.addEventListener('click',(event) =>{
    const isHidden = passInput.type === 'password';

    passInput.type = passInput.type === 'password' ? 'text' : 'password';
    passInput.type = isHidden ? 'text' : 'password';

    passInputCon.type = passInputCon.type === 'password' ? 'text' : 'password';
    passInputCon.type = isHidden ? 'text' : 'password';
    
    hideEye.style.display = isHidden ? 'none' : 'block';
    showEye.style.display = isHidden ? 'block' : 'none';
    
});

/* Auto Format the phone number */
phoneInput.addEventListener("input", function (e) {
  let value = e.target.value.replace(/\D/g, "");
  let formatted = "";

  if (value.length > 0) {
    formatted = "(" + value.substring(0, 3);
  }
  if (value.length >= 4) {
    formatted += ") " + value.substring(3, 6);
  }
  if (value.length >= 7) {
    formatted += "-" + value.substring(6, 10);
  }

  e.target.value = formatted;
});console.log("✅ chat.js loaded");