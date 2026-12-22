/**
 * Navegação principal
 * Tema: Mariana Adestramento
 *
 * Controla:
 * - Menu mobile
 * - Overlay
 * - Acessibilidade
 * - Estado visual após rolagem
 */

(() => {
  "use strict";

  // ========================================
  // ELEMENTOS DO DOM
  // ========================================

  const header = document.querySelector("#site-header");

  if (!header) {
    return;
  }

  const menuToggle = header.querySelector(".site-header__menu-toggle");

  const navigation = header.querySelector("#primary-navigation");

  const overlay = document.querySelector(".site-header__overlay");

  const desktopMedia = window.matchMedia("(min-width: 1024px)");

  // ========================================
  // ESTADO VISUAL DA ROLAGEM
  // ========================================

  function updateScrollState() {
    const isScrolled = window.scrollY > 10;

    header.classList.toggle("is-scrolled", isScrolled);
  }

  window.addEventListener("scroll", updateScrollState, { passive: true });

  updateScrollState();

  // ========================================
  // VERIFICAÇÃO DOS ELEMENTOS
  // ========================================

  if (!menuToggle || !navigation || !overlay) {
    return;
  }

  // ========================================
  // ESTADO DO MENU
  // ========================================

  let isMenuOpen = false;

  function updateMenuState() {
    header.classList.toggle("is-menu-open", isMenuOpen);

    menuToggle.setAttribute("aria-expanded", String(isMenuOpen));

    menuToggle.setAttribute(
      "aria-label",
      isMenuOpen ? "Fechar menu de navegação" : "Abrir menu de navegação",
    );
    overlay.hidden = !isMenuOpen;
  }

  // ========================================
  // ABRIR MENU
  // ========================================

  function openMenu() {
    if (desktopMedia.matches) {
      return;
    }

    isMenuOpen = true;

    updateMenuState();

    const firstLink = navigation.querySelector("a");

    if (firstLink) {
      firstLink.focus();
    }
  }

  // ========================================
  // FECHAR MENU
  // ========================================

  function closeMenu(restoreFocus = false) {
    if (!isMenuOpen) {
      return;
    }

    isMenuOpen = false;

    updateMenuState();

    if (restoreFocus) {
      menuToggle.focus();
    }
  }

  // ========================================
  // ALTERNAR MENU
  // ========================================

  function toggleMenu() {
    if (isMenuOpen) {
      closeMenu();
    } else {
      openMenu();
    }
  }

  // ========================================
  // CLIQUE NO BOTÃO
  // ========================================

  menuToggle.addEventListener("click", toggleMenu);

  // ========================================
  // CLIQUE NO OVERLAY
  // ========================================

  overlay.addEventListener("click", () => {
    closeMenu(true);
  });

  // ========================================
  // CLIQUE NOS LINKS
  // ========================================

  navigation.addEventListener("click", (event) => {
    const link = event.target.closest("a");

    if (link && navigation.contains(link)) {
      closeMenu();
    }
  });

  // ========================================
  // NAVEGAÇÃO PELO TECLADO
  // ========================================

  document.addEventListener("keydown", (event) => {
    if (!isMenuOpen) {
      return;
    }

    if (event.key === "Escape") {
      event.preventDefault();

      closeMenu(true);

      return;
    }

    if (event.key !== "Tab") {
      return;
    }

    const focusableElements = [
      menuToggle,
      ...navigation.querySelectorAll('a[href]:not([tabindex="-1"])'),
    ];

    const firstElement = focusableElements[0];

    const lastElement = focusableElements[focusableElements.length - 1];

    if (event.shiftKey && document.activeElement === lastElement) {
      event.preventDefault();

      lastElement.focus();
    } else if (!event.shiftKey && document.activeElement === lastElement) {
      event.preventDefault();

      firstElement.focus();
    }
  });

  // ========================================
  // MUDANÇA DE BREAKPOINT
  // ========================================

  function handleBreakpointchange() {
    if (desktopMedia.matches) {
      closeMenu();
    }
  }

  desktopMedia.addEventListener("change", handleBreakpointchange);

  // ========================================
  // INICIALIZAÇÃO
  // ========================================

  menuToggle.hidden = false;

  header.classList.add("has-navigation-js");

  updateMenuState();
})();
