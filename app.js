document.querySelectorAll('.faq-question').forEach(button => {
  button.addEventListener('click', () => {
    const currentlyActive = document.querySelector('.faq-question.active');
    if(currentlyActive && currentlyActive !== button) {
      currentlyActive.classList.remove('active');
      currentlyActive.nextElementSibling.classList.remove('show');
    }

    button.classList.toggle('active');
    button.nextElementSibling.classList.toggle('show');
  });
});


document.addEventListener("DOMContentLoaded", function() {
  const boxes = document.querySelectorAll(".process-box");

  boxes.forEach(box => {
    box.addEventListener("click", () => {
      // sab boxes se 'active' class hatao
      boxes.forEach(b => {
        if (b !== box) b.classList.remove("active");
      });

      // jis box par click hua, usko toggle karo
      box.classList.toggle("active");
    });
  });
});




setTimeout(() => {
  const loader = document.getElementById("loader");
  loader.style.opacity = "0";
  setTimeout(() => loader.style.display="none", 500);
}, 5000);




