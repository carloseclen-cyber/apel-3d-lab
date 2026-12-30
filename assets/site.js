document.addEventListener("DOMContentLoaded", () => {
  const menu = document.querySelector("[data-menu]"),
    nav = document.querySelector("#site-nav");
  if (menu && nav)
    menu.addEventListener("click", () => {
      const open = nav.classList.toggle("open");
      menu.setAttribute("aria-expanded", String(open));
    });
  document.querySelectorAll("[data-gallery]").forEach((g) => {
    const main = g.querySelector("[data-main-image]"),
      thumbs = [...g.querySelectorAll("[data-thumb]")];
    let index = 0;
    const show = (i) => {
      if (!main || !thumbs.length) return;
      index = (i + thumbs.length) % thumbs.length;
      main.src = thumbs[index].dataset.src;
      thumbs.forEach((t, n) => t.classList.toggle("active", n === index));
      const count = g.querySelector("[data-count]");
      if (count) count.textContent = index + 1 + " / " + thumbs.length;
    };
    thumbs.forEach((t, i) => t.addEventListener("click", () => show(i)));
    g.querySelector("[data-prev]")?.addEventListener("click", () =>
      show(index - 1),
    );
    g.querySelector("[data-next]")?.addEventListener("click", () =>
      show(index + 1),
    );
  });
  document.querySelectorAll("[data-upload]").forEach((input) => {
    const preview = input.closest("form").querySelector("[data-preview]");
    let files = [];
    input.addEventListener("change", () => {
      const selected = [...input.files];
      if (typeof DataTransfer !== "undefined") {
        files.push(...selected);
        const transfer = new DataTransfer();
        files.forEach((f) => transfer.items.add(f));
        input.files = transfer.files;
      } else files = selected;
      render();
    });
    function render() {
      if (!preview) return;
      const count = input.closest("form").querySelector("[data-image-count]");
      if (count) count.value = String(files.length);
      preview
        .querySelectorAll("img")
        .forEach((img) => URL.revokeObjectURL(img.src));
      preview.replaceChildren();
      files.forEach((file, i) => {
        const item = document.createElement("div");
        item.className = "preview-item";
        const img = document.createElement("img");
        img.src = URL.createObjectURL(file);
        img.alt = file.name;
        item.append(img);
        if (typeof DataTransfer !== "undefined") {
          const remove = document.createElement("button");
          remove.type = "button";
          remove.textContent = "×";
          remove.setAttribute("aria-label", "Remover " + file.name);
          remove.onclick = () => {
            files.splice(i, 1);
            const dt = new DataTransfer();
            files.forEach((f) => dt.items.add(f));
            input.files = dt.files;
            render();
          };
          item.append(remove);
        }
        preview.append(item);
      });
    }
  });
  const root = document.documentElement;
  try {
    const accent = localStorage.getItem("apel-accent");
    if (["gold", "navy", "green"].includes(accent))
      root.dataset.accent = accent;
    if (localStorage.getItem("apel-large") === "1")
      document.body.classList.add("large-font");
  } catch (e) {}
  const accentSelect = document.querySelector("#accent"),
    large = document.querySelector("#large-text");
  if (accentSelect) {
    accentSelect.value = root.dataset.accent || "gold";
    accentSelect.addEventListener("change", () => {
      root.dataset.accent = accentSelect.value;
      try {
        localStorage.setItem("apel-accent", accentSelect.value);
      } catch (e) {}
    });
  }
  if (large) {
    large.checked = document.body.classList.contains("large-font");
    large.addEventListener("change", () => {
      document.body.classList.toggle("large-font", large.checked);
      try {
        localStorage.setItem("apel-large", large.checked ? "1" : "0");
      } catch (e) {}
    });
  }
});
