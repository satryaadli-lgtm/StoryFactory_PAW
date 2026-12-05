document.addEventListener("DOMContentLoaded", () => {
  
  const masthead = document.getElementById("masthead-text");
  if (masthead) {
    const targetWord = "STORYFACTORY";
    const letters = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
    let step = 0;

    const timer = setInterval(() => {
      masthead.textContent = targetWord
        .split("")
        .map((char, idx) =>
          idx < step
            ? targetWord[idx]
            : letters[Math.floor(Math.random() * letters.length)],
        )
        .join("");

      if (step >= targetWord.length) clearInterval(timer);
      step += 0.5;
    }, 35);
  }

  
  const genreCards = document.querySelectorAll(".genre-card");
  const captionEl = document.getElementById("genre-caption");

  genreCards.forEach((card, index) => {
    card.addEventListener("mousemove", (e) => {
      const rect = card.getBoundingClientRect();
      const x = (e.clientX - rect.left) / rect.width - 0.5;
      const y = (e.clientY - rect.top) / rect.height - 0.5;
      card.style.transform = `translateY(-6px) rotateX(${-y * 12}deg) rotateY(${x * 12}deg)`;
    });

    card.addEventListener("mouseleave", () => {
      card.style.transform = "translateY(0) rotateX(0) rotateY(0)";
    });

    card.addEventListener("click", () => {
      genreCards.forEach((c) => c.classList.remove("active"));
      card.classList.add("active");
      if (captionEl && card.dataset.prompt) {
        const [label, desc] = card.dataset.prompt.split(":");
        captionEl.innerHTML = `<span>${label}:</span>${desc}`;
      }
    });

    let phase = index * 1.4;
    const floatCard = () => {
      if (!card.matches(":hover")) {
        phase += 0.03;
        const offsetY = Math.sin(phase) * 4;
        card.style.transform = `translateY(${offsetY}px)`;
      }
      requestAnimationFrame(floatCard);
    };
    floatCard();
  });

 
  const canvas = document.getElementById("bg-particles");
  if (canvas) {
    const ctx = canvas.getContext("2d");
    const resize = () => {
      canvas.width = window.innerWidth;
      canvas.height = window.innerHeight;
    };
    resize();
    window.addEventListener("resize", resize);

    const particles = Array.from({ length: 32 }, () => ({
      x: Math.random() * canvas.width,
      y: Math.random() * canvas.height,
      r: Math.random() * 2.2 + 0.8,
      vy: Math.random() * 0.5 + 0.2,
      alpha: Math.random() * 0.55 + 0.2,
    }));

    const render = () => {
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      particles.forEach((p) => {
        p.y -= p.vy;
        if (p.y < -10) {
          p.y = canvas.height + 10;
          p.x = Math.random() * canvas.width;
        }
        ctx.beginPath();
        ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
        ctx.fillStyle = `rgba(245, 158, 11, ${p.alpha})`;
        ctx.fill();
      });
      requestAnimationFrame(render);
    };
    render();
  }
});
