document.addEventListener("DOMContentLoaded", function () {
    var svgStart =
        '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">';
    var eyeOpen =
        svgStart +
        '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
    var eyeOff =
        svgStart +
        '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>';

    var rules = [
        [
            "Au moins 8 caractères",
            function (v) {
                return v.length >= 8;
            },
        ],
        [
            "Au moins une lettre",
            function (v) {
                return /[A-Za-z]/.test(v);
            },
        ],
        [
            "Au moins un chiffre",
            function (v) {
                return /\d/.test(v);
            },
        ],
    ];

    document
        .querySelectorAll('input[type="password"]')
        .forEach(function (input) {
            // Enveloppe le champ pour positionner l'œil
            var wrapper = document.createElement("div");
            wrapper.className = "password-wrapper";
            input.parentNode.insertBefore(wrapper, input);
            wrapper.appendChild(input);

            var btn = document.createElement("button");
            btn.type = "button";
            btn.className = "password-toggle";
            btn.setAttribute("aria-label", "Afficher le mot de passe");
            btn.innerHTML = eyeOpen;
            wrapper.appendChild(btn);

            btn.addEventListener("click", function () {
                var show = input.type === "password";
                input.type = show ? "text" : "password";
                btn.innerHTML = show ? eyeOff : eyeOpen;
                btn.setAttribute(
                    "aria-label",
                    show
                        ? "Masquer le mot de passe"
                        : "Afficher le mot de passe",
                );
            });

            // Liste des conditions (uniquement si le champ a data-password-rules)
            if (input.hasAttribute("data-password-rules")) {
                var list = document.createElement("ul");
                list.className = "password-rules";
                var items = rules.map(function (r) {
                    var li = document.createElement("li");
                    li.textContent = r[0];
                    list.appendChild(li);
                    return li;
                });
                wrapper.insertAdjacentElement("afterend", list);

                var check = function () {
                    rules.forEach(function (r, i) {
                        items[i].classList.toggle("ok", r[1](input.value));
                    });
                };
                input.addEventListener("input", check);
                check();
            }
        });
});
