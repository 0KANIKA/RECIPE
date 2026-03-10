const steps = document.querySelectorAll('.fade-step');
steps.forEach((step, i) => setTimeout(() => step.classList.add('show'), i*500));