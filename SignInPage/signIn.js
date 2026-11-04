const passInput = document.getElementById("userPass");
const showEye = document.getElementById("showPass");
const hideEye = document.getElementById("hidePass");
const showHideBtn = document.getElementById("hideShowPass");



showHideBtn.addEventListener('click',(event) =>{
    const isHidden = passInput.type === 'password';

    passInput.type = passInput.type === 'password' ? 'text' : 'password';
    passInput.type = isHidden ? 'text' : 'password';

    hideEye.style.display = isHidden ? 'none' : 'block';
    showEye.style.display = isHidden ? 'block' : 'none';
    
});
