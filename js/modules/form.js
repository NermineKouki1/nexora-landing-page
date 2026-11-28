const namePattern = /^\p{L}[\p{L}\s'’-]*$/u;
const tunisianPhonePattern = /^(?:\+216|00216)?[2-579]\d{7}$/;
const emailPattern = /^[A-Z0-9_!#$%&'*+/=?^`{|}~-]+(?:\.[A-Z0-9_!#$%&'*+/=?^`{|}~-]+)*@(?:[A-Z0-9](?:[A-Z0-9-]*[A-Z0-9])?\.)+[A-Z]{2,}$/i;
const allowedSubjects = ["web", "mobile", "ia", "autre"];

export function initForm() {
  const form = document.querySelector(".contact-form");
  if (!form) return;

  const fields = {
    nom: form.elements.namedItem("nom"),
    email: form.elements.namedItem("email"),
    telephone: form.elements.namedItem("telephone"),
    sujet: form.elements.namedItem("sujet"),
    message: form.elements.namedItem("message"),
    consent: form.elements.namedItem("consent")
  };
  const counter = form.querySelector("#compteur-message");
  const success = form.querySelector(".form-success");
  const submitButton = form.querySelector('button[type="submit"]');
  const submitLabel = submitButton ? submitButton.textContent : "";
  let submissionPending = false;

  form.noValidate = true;

  function getError(fieldName, field) {
    const value = field.value.trim();
    if (fieldName === "nom") {
      if (!value) return "Veuillez saisir votre nom.";
      if (value.length < 3) return "Le nom doit contenir au moins 3 caractères.";
      if (!namePattern.test(value)) return "Utilisez uniquement des lettres, espaces, apostrophes ou traits d'union.";
    }
    if (fieldName === "email") {
      if (!value) return "Veuillez saisir votre adresse e-mail.";
      if (!emailPattern.test(value) || !field.validity.valid) return "Veuillez saisir une adresse e-mail valide.";
    }
    if (fieldName === "telephone" && value && !tunisianPhonePattern.test(value)) {
      return "Saisissez un numéro tunisien valide de 8 chiffres, avec l'indicatif +216 ou 00216 facultatif.";
    }
    if (fieldName === "sujet" && !allowedSubjects.includes(value)) {
      return "Veuillez sélectionner un sujet valide.";
    }
    if (fieldName === "message") {
      if (!value) return "Veuillez saisir votre message.";
      if (value.length < 20) return "Le message doit contenir au moins 20 caractères.";
      if (value.length > 500) return "Le message ne peut pas dépasser 500 caractères.";
    }
    if (fieldName === "consent" && !field.checked) {
      return "Votre accord est nécessaire pour envoyer le formulaire.";
    }
    return "";
  }

  function validateField(fieldName, field) {
    const errorElement = form.querySelector(`#erreur-${fieldName}`);
    const error = getError(fieldName, field);
    if (error) {
      field.setAttribute("aria-invalid", "true");
      if (errorElement) errorElement.textContent = error;
    } else {
      field.removeAttribute("aria-invalid");
      if (errorElement) errorElement.textContent = "";
    }
    return !error;
  }

  function clearFieldErrors() {
    Object.entries(fields).forEach(([fieldName, field]) => {
      if (!field) return;
      field.removeAttribute("aria-invalid");
      const errorElement = form.querySelector(`#erreur-${fieldName}`);
      if (errorElement) errorElement.textContent = "";
    });
  }

  function showFieldErrors(errors) {
    Object.entries(errors).forEach(([fieldName, message]) => {
      const field = fields[fieldName];
      const errorElement = form.querySelector(`#erreur-${fieldName}`);
      if (!field || !errorElement || typeof message !== "string") return;
      field.setAttribute("aria-invalid", "true");
      errorElement.textContent = message;
    });
  }

  function showStatus(message, isError) {
    if (!success) return;
    success.textContent = message;
    success.classList.toggle("is-error", isError);
    success.hidden = false;
  }

  Object.entries(fields).forEach(([fieldName, field]) => {
    if (!field) return;
    field.addEventListener("blur", () => validateField(fieldName, field));
    field.addEventListener("input", () => {
      if (field.hasAttribute("aria-invalid")) validateField(fieldName, field);
      if (fieldName === "message" && counter) {
        counter.textContent = `${field.value.length} / 500`;
      }
      if (success && !success.hidden) {
        success.hidden = true;
        success.classList.remove("is-error");
      }
    });
    if (fieldName === "consent") {
      field.addEventListener("change", () => {
        if (field.hasAttribute("aria-invalid")) validateField(fieldName, field);
      });
    }
  });

  form.addEventListener("submit", (event) => {
    event.preventDefault();
    if (submissionPending) return;

    const invalidFields = Object.entries(fields)
      .filter(([, field]) => field)
      .filter(([fieldName, field]) => !validateField(fieldName, field));

    if (invalidFields.length > 0) {
      invalidFields[0][1].focus();
      return;
    }

    submissionPending = true;
    if (submitButton) {
      submitButton.disabled = true;
      submitButton.textContent = "Envoi en cours...";
    }

    fetch("api/contact.php", {
      method: "POST",
      body: new FormData(form)
    })
      .then(async (response) => {
        let data;
        try {
          data = await response.json();
        } catch {
          throw new Error("Le serveur a renvoyé une réponse illisible.");
        }

        if (data.success === true) {
          showStatus(data.message, false);
          form.reset();
          clearFieldErrors();
          if (counter) counter.textContent = "0 / 500";
          return;
        }

        if (data.errors && typeof data.errors === "object") {
          clearFieldErrors();
          showFieldErrors(data.errors);
          const firstInvalidField = Object.keys(data.errors)
            .map((fieldName) => fields[fieldName])
            .find(Boolean);
          if (firstInvalidField) firstInvalidField.focus();
          showStatus(data.message || "Veuillez corriger les erreurs indiquées.", true);
          return;
        }

        showStatus(data.message || "Votre message n'a pas pu être envoyé.", true);
      })
      .catch(() => {
        showStatus("Le serveur est momentanément injoignable. Veuillez réessayer plus tard.", true);
      })
      .finally(() => {
        submissionPending = false;
        if (submitButton) {
          submitButton.disabled = false;
          submitButton.textContent = submitLabel;
        }
      });
  });
}
