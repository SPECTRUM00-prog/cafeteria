document.addEventListener("DOMContentLoaded", () => {
  const filtros = [
    { input: "filter-producto", card: ".producto-card" },
    { input: "filter-categoria", card: ".categoria-card" },
    { input: "filter-usuario", card: ".usuario-card" },
    { input: "filter-empleado", card: ".empleado-card" },
    { input: "filter-mesa", card: ".mesa-card" },
    { input: "filter-pedido", card: ".pedido-card" }
  ];

  filtros.forEach((filtro) => {
    const input = document.getElementById(filtro.input);
    const cards = document.querySelectorAll(filtro.card);

    if (input) {
      input.addEventListener("input", (e) => {
        const searchTerm = e.target.value.toLowerCase().trim();

        cards.forEach((card) => {
          const nombre = (card.getAttribute("data-nombre") || "").toLowerCase();
          if (nombre.includes(searchTerm)) {
            card.style.display = "block";
          } else {
            card.style.display = "none";
          }
        });
      });
    }
  });

  const botonesInfo = document.querySelectorAll(".btn-info-card");

  botonesInfo.forEach((btn) => {
    btn.addEventListener("click", (e) => {
      const info = e.target.getAttribute("data-info") || "Elemento seleccionado";
      alert(info);
    });
  });
});