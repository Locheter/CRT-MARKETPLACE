// Hide loader after page fully loads
window.addEventListener("load", function() {
  const loader = document.getElementById("loader");
  loader.style.opacity = "1";
  setTimeout(() => {
    loader.style.transition = "opacity 0.5s ease";
    loader.style.opacity = "0";
    setTimeout(() => loader.style.display = "none", 500);
  }, 300);
});

// Show loader when navigating away
document.addEventListener("DOMContentLoaded", function() {
  document.querySelectorAll("a").forEach(link => {
    link.addEventListener("click", function(e) {
      if (this.href && !this.href.startsWith("#") && !this.target) {
        const loader = document.getElementById("loader");
        loader.style.display = "flex";
        loader.style.opacity = "1";
      }
    });
  });
});
