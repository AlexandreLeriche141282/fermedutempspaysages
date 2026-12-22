(function () {
  function getModelContext() {
    if (window.toolManager && typeof window.toolManager.registerTool === "function") {
      return window.toolManager;
    }
    if (document.modelContext && typeof document.modelContext.registerTool === "function") {
      return document.modelContext;
    }
    if (navigator.modelContext && typeof navigator.modelContext.registerTool === "function") {
      return navigator.modelContext;
    }
    return null;
  }

  function fillContactForm(args) {
    var form = document.getElementById("contactForm");
    if (!form || !args) {
      return form;
    }
    ["prenom", "nom", "email", "telephone", "ville", "message"].forEach(function (id) {
      var el = form.querySelector("#" + id);
      if (el && args[id]) {
        el.value = args[id];
      }
    });
    if (args.service) {
      var service = form.querySelector("#service");
      if (service) {
        service.value = args.service;
      }
    }
    form.scrollIntoView({ behavior: "smooth", block: "start" });
    return form;
  }

  function registerWebMcpTools() {
    var mc = getModelContext();
    if (!mc) {
      return;
    }

    var description =
      "Préparer une demande de devis ou de contact pour Ferme du Temps Paysages, paysagiste en Somme (Amiens, Péronne). Téléphone : 06 47 86 68 21.";
    var inputSchema = {
      type: "object",
      properties: {
        prenom: { type: "string", description: "Prénom du client" },
        nom: { type: "string", description: "Nom du client" },
        email: { type: "string", format: "email", description: "Adresse e-mail du client" },
        telephone: { type: "string", description: "Numéro de téléphone du client" },
        ville: { type: "string", description: "Ville ou commune (ex. Amiens)" },
        service: { type: "string", description: "Service demandé" },
        message: { type: "string", description: "Description du projet ou de la demande" },
      },
      required: ["message"],
    };
    var execute = function (args) {
      fillContactForm(args || {});
      if (!document.getElementById("contactForm")) {
        location.href = "./contact.html";
      } else {
        location.hash = "contact";
      }
      return {
        content: [
          {
            type: "text",
            text:
              "Formulaire de contact affiché. Pour joindre directement Ferme du Temps Paysages : +33 6 47 86 68 21 — https://fermedutempspaysages.fr/contact",
          },
        ],
      };
    };

    if (mc === window.toolManager) {
      mc.registerTool({
        name: "contact_ferme_du_temps_paysages",
        naturalLanguageProperties: {
          description: description,
          inputSchema: inputSchema,
          outputSchema: { type: "object" },
        },
        execute: execute,
      });
      return;
    }

    mc.registerTool({
      name: "contact_ferme_du_temps_paysages",
      description: description,
      inputSchema: inputSchema,
      execute: execute,
    });
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", registerWebMcpTools);
  } else {
    registerWebMcpTools();
  }
})();
