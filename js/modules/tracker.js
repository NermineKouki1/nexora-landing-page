export function initTracker() {
  document.querySelectorAll("[data-track]").forEach((element) => {
    element.addEventListener("click", () => {
      const buttonName = element.getAttribute("data-track");
      if (!buttonName) return;

      fetch("api/track_click.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ button_name: buttonName }),
        keepalive: true
      }).catch(() => {
        // Tracking is non-critical and must not interrupt navigation or form submission.
      });
    });
  });
}
