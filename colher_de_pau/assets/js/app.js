document.addEventListener("DOMContentLoaded", function () {
    // Menu mobile e painel de categorias
    document.querySelectorAll("[data-alternar]").forEach(function (botao) {
        var alvo = document.getElementById(botao.dataset.alternar);
        if (!alvo) return;

        botao.addEventListener("click", function (evento) {
            evento.stopPropagation();
            var aberto = alvo.classList.toggle("aberto");
            botao.setAttribute("aria-expanded", aberto ? "true" : "false");
        });
    });

    var painel = document.getElementById("painel-categorias");
    document.addEventListener("click", function (evento) {
        if (painel && painel.classList.contains("aberto") && !painel.contains(evento.target)) {
            painel.classList.remove("aberto");
            document.querySelectorAll('[data-alternar="painel-categorias"]').forEach(function (b) {
                b.setAttribute("aria-expanded", "false");
            });
        }
    });

    document.addEventListener("keydown", function (evento) {
        if (evento.key === "Escape" && painel) {
            painel.classList.remove("aberto");
        }
    });

    // Carrossel de destaques
    var carrossel = document.querySelector("[data-carrossel]");
    if (carrossel) {
        var slides = carrossel.querySelectorAll("[data-slide]");
        var pontos = carrossel.querySelectorAll("[data-ponto]");
        var atual = 0;
        var timer = null;

        function mostrar(indice) {
            atual = (indice + slides.length) % slides.length;
            slides.forEach(function (slide, i) {
                slide.classList.toggle("ativo", i === atual);
                slide.setAttribute("aria-hidden", i === atual ? "false" : "true");
            });
            pontos.forEach(function (ponto, i) {
                ponto.classList.toggle("ativo", i === atual);
            });
        }

        function reiniciar() {
            clearInterval(timer);
            if (slides.length > 1 && !window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
                timer = setInterval(function () { mostrar(atual + 1); }, 7000);
            }
        }

        var anterior = carrossel.querySelector("[data-anterior]");
        var proximo = carrossel.querySelector("[data-proximo]");
        if (anterior) anterior.addEventListener("click", function () { mostrar(atual - 1); reiniciar(); });
        if (proximo) proximo.addEventListener("click", function () { mostrar(atual + 1); reiniciar(); });
        pontos.forEach(function (ponto) {
            ponto.addEventListener("click", function () { mostrar(Number(ponto.dataset.ponto)); reiniciar(); });
        });

        carrossel.addEventListener("mouseenter", function () { clearInterval(timer); });
        carrossel.addEventListener("mouseleave", reiniciar);

        mostrar(0);
        reiniciar();
    }

    // Linhas dinâmicas da lista de ingredientes
    var lista = document.getElementById("lista-ingredientes");
    var modelo = document.getElementById("modelo-ingrediente");
    var adicionar = document.querySelector("[data-adicionar-ingrediente]");

    if (lista && modelo && adicionar) {
        adicionar.addEventListener("click", function () {
            var linha = modelo.content.firstElementChild.cloneNode(true);
            lista.appendChild(linha);
            linha.querySelector("input").focus();
        });

        lista.addEventListener("click", function (evento) {
            var botao = evento.target.closest("[data-remover-ingrediente]");
            if (!botao) return;
            var linha = botao.closest(".linha-ingrediente");
            if (lista.querySelectorAll(".linha-ingrediente").length > 1) {
                linha.remove();
            } else {
                linha.querySelectorAll("input").forEach(function (campo) { campo.value = ""; });
            }
        });
    }

    // Prévia da foto antes de enviar
    document.querySelectorAll("[data-previa]").forEach(function (campo) {
        var imagem = document.getElementById(campo.dataset.previa);
        campo.addEventListener("change", function () {
            var arquivo = campo.files[0];
            if (imagem && arquivo && arquivo.type.indexOf("image/") === 0) {
                imagem.src = URL.createObjectURL(arquivo);
            }
        });
    });

    // Confirmação antes de excluir ou cancelar
    document.querySelectorAll("[data-confirmar]").forEach(function (form) {
        form.addEventListener("submit", function (evento) {
            if (!window.confirm(form.dataset.confirmar)) {
                evento.preventDefault();
            }
        });
    });

    // Avisos de sucesso e erro
    document.querySelectorAll("[data-fechar-aviso]").forEach(function (botao) {
        botao.addEventListener("click", function () {
            var aviso = botao.closest(".aviso");
            if (aviso) aviso.remove();
        });
    });

    // Imprimir receita
    document.querySelectorAll("[data-imprimir]").forEach(function (botao) {
        botao.addEventListener("click", function () { window.print(); });
    });
});
