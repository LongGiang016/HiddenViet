document.addEventListener("DOMContentLoaded", () => {
  //
  // Counter
  //
  const animNum = (EL) => {
    if (EL._isAnimated) return; // Animate only once!
    EL._isAnimated = true;

    $(EL)
      .prop("Counter", 0)
      .animate(
        {
          Counter: EL.dataset.counter,
        },
        {
          duration: 5000,
          easing: "linear",
          step: function (now) {
            const text = Math.ceil(now).toLocaleString("en-US");
            const html = text
              .split(",")
              .map((n) => `<span class="count">${n}</span>`)
              .join(",");
            $(this).html(html);
          },
        }
      );
  };

  const inViewport = (entries, observer) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) animNum(entry.target);
    });
  };

  $("[data-counter]").each((i, EL) => {
    const observer = new IntersectionObserver(inViewport);
    observer.observe(EL);
  });
});

document.addEventListener("DOMContentLoaded", function () {
  const buttons = document.querySelectorAll(".tab-btn");
  const contents = document.querySelectorAll(".tab-content");

  buttons.forEach((btn) => {
    btn.addEventListener("click", function () {
      buttons.forEach((b) => b.classList.remove("active"));
      contents.forEach((c) => c.classList.remove("active"));

      btn.classList.add("active");
      const target = document.getElementById(btn.dataset.target);
      if (target) target.classList.add("active");
    });
  });
});
(function () {
  const groups = document.querySelectorAll(".reveal-group");
  if (!groups.length) return;

  const io = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;

        const group = entry.target;
        const items = group.querySelectorAll(".reveal:not(.is-visible)");
        const stagger = parseInt(group.dataset.stagger || "100", 10); // ms

        items.forEach((el, i) => {
          el.style.transitionDelay = i * stagger + "ms";
          // force reflow để delay ăn chắc nếu vừa set inline style
          void el.offsetWidth;
          el.classList.add("is-visible");
        });
        io.unobserve(group);
      });
    },
    { threshold: 0.15, rootMargin: "0px 0px -10% 0px" }
  );

  groups.forEach((g) => io.observe(g));
})();
