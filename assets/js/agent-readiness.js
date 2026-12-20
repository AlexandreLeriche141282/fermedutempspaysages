(function () {
  function registerWebMcpTools() {
    var mc = navigator.modelContext;
    if (!mc || typeof mc.registerTool !== "function") {
      return;
    }

    mc.registerTool({
      name: "contact_ferme_du_temps_paysages",
      description:
        "Préparer une demande de devis ou de contact pour Ferme du Temps Paysages, paysagiste en Somme (Amiens, Péronne). Téléphone : 06 47 86 68 21.",
      inputSchema: {
        type: "object",
        properties: {
          prenom: { type: "string", description: "Prénom du client" },
          nom: { type: "string", description: "Nom du client" },
          email: { type: "string", format: "email" },
          telephone: { type: "string" },
          ville: { type: "string", description: "Ville ou commune (ex. Amiens)" },
          message: { type: "string", description: "Description du projet ou de la demande" },
        },
        required: ["message"],
      },
      execute: function (args) {
        var form = document.getElementById("contactForm");
        if (form && args) {
          var fields = ["prenom", "nom", "email", "telephone", "ville", "message"];
          fields.forEach(function (id) {
            var el = form.querySelector("#" + id);
            if (el && args[id]) {
              el.value = args[id];
            }
          });
        }
        if (form) {
          form.scrollIntoView({ behavior: "smooth", block: "start" });
        }
        location.hash = "contact";
        return {
          content: [
            {
              type: "text",
              text:
                "Formulaire de contact affiché. Pour joindre directement Ferme du Temps Paysages : +33 6 47 86 68 21 — https://fermedutempspaysages.fr/#contact",
            },
          ],
        };
      },
    });
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", registerWebMcpTools);
  } else {
    registerWebMcpTools();
  }
})();