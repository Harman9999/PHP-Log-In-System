<?php
header("Content-Type: application/javascript");
?>

document.addEventListener('DOMContentLoaded', () => {
  const accountIcon = document.getElementById("accountIcon");
  const accountMenu = document.getElementById("accountMenu");
  const container   = document.querySelector('.accountContainer');
  const btnStarted  = document.getElementById("getStartedBtn");
  const signInRef   = document.getElementById('homeLogo');

  if (accountIcon && accountMenu) {
    accountIcon.addEventListener("mouseover", () => {
      accountMenu.style.display = "block";
      console.log("account menu hover works");
    });

    accountIcon.addEventListener("mouseleave", () => {
      setTimeout(() => {
        if (!accountMenu.matches(":hover") && !accountIcon.matches(":hover")) {
          accountMenu.style.display = "none";
        }
      }, 150);
    });

    accountMenu.addEventListener("mouseleave", () => {
      setTimeout(() => {
        if (!accountMenu.matches(":hover") && !accountIcon.matches(":hover")) {
          accountMenu.style.display = "none";
        }
      }, 150);
    });
  }

  if (btnStarted) {
    btnStarted.addEventListener('click', () => {
      console.log("Get Started button clicked!");
    });
  }
});
