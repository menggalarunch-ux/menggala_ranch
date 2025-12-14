document.addEventListener('DOMContentLoaded', () => {
  const colors = ['#22c55e', '#3b82f6', '#facc15', '#f87171', '#a855f7', '#14b8a6'];

  const createConfetti = () => {
    const confetti = document.createElement('div');
    confetti.classList.add('confetti');
    confetti.style.left = `${Math.random() * 100}vw`;
    confetti.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
    const size = Math.random() * 8 + 5;
    confetti.style.width = `${size}px`;
    confetti.style.height = `${size}px`;
    confetti.style.animationDuration = `${Math.random() * 3 + 3}s`;
    confetti.style.animationDelay = `${Math.random()}s`;

    document.body.append(confetti);
    setTimeout(() => confetti.remove(), 6000);
  };

  setInterval(createConfetti, 200);
});

