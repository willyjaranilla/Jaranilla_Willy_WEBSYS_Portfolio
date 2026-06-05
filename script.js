document.addEventListener("DOMContentLoaded", () => {
  initThemeToggle();
  initScrollReveal();
  initTechStackModal();
  initProjectsModal();
  initProjectPreviewModal();
  initGalleryScroll();
  initGalleryModal();
  initContactForm();
  initWordStagger();
  initChatbot();
});

function lockScroll() {
  const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;
  document.body.style.paddingRight = `${scrollbarWidth}px`;
  const chatbot = document.querySelector('.chatbot-container');
  if (chatbot) chatbot.style.transform = `translateX(-${scrollbarWidth}px)`;
  document.body.style.overflow = "hidden";
}

function unlockScroll() {
  document.body.style.paddingRight = "";
  const chatbot = document.querySelector('.chatbot-container');
  if (chatbot) chatbot.style.transform = "";
  document.body.style.overflow = "";
}

function initWordStagger() {
  const containers = document.querySelectorAll(".word-animate");
  containers.forEach((container) => {
    let globalIndex = 1;

    function wrapWords(node) {
      if (node.nodeType === Node.TEXT_NODE) {
        const text = node.textContent;
        if (!text.trim()) return;

        const tokens = text.split(/(\s+)/);
        const fragment = document.createDocumentFragment();

        tokens.forEach((token) => {
          if (token.trim()) {
            const span = document.createElement("span");
            span.className = "stagger-word";
            span.style.animationDelay = `${globalIndex * 0.012}s`;
            span.textContent = token;
            fragment.appendChild(span);
            globalIndex++;
          } else {
            fragment.appendChild(document.createTextNode(token));
          }
        });

        node.parentNode.replaceChild(fragment, node);
      } else if (node.nodeType === Node.ELEMENT_NODE) {
        Array.from(node.childNodes).forEach((child) => wrapWords(child));
      }
    }

    Array.from(container.childNodes).forEach((child) => wrapWords(child));
  });
}

function initScrollReveal() {
  const elements = document.querySelectorAll(
    ".card, .section-title, .project-card",
  );

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("visible");
          observer.unobserve(entry.target);
        }
      });
    },
    {
      threshold: 0.1,
      rootMargin: "0px 0px -40px 0px",
    },
  );

  elements.forEach((el) => {
    if (!el.classList.contains("visible")) {
      observer.observe(el);
    }
  });
}

function showToast(message, type = "success") {
  const existing = document.querySelector(".toast");
  if (existing) existing.remove();

  const toast = document.createElement("div");
  toast.className = `toast ${type}`;
  toast.textContent = message;
  document.body.appendChild(toast);

  requestAnimationFrame(() => {
    toast.classList.add("show");
  });

  setTimeout(() => {
    toast.classList.remove("show");
    setTimeout(() => toast.remove(), 400);
  }, 4000);
}

function initThemeToggle() {
  const themeToggle = document.getElementById("theme-toggle");

  const savedTheme = localStorage.getItem("theme");
  const systemPrefersDark = window.matchMedia(
    "(prefers-color-scheme: dark)",
  ).matches;

  if (savedTheme === "dark" || (!savedTheme && systemPrefersDark)) {
    document.body.classList.add("dark-mode");
  } else {
    document.body.classList.remove("dark-mode");
  }

  if (themeToggle) {
    themeToggle.addEventListener("click", () => {
      document.body.classList.toggle("dark-mode");
      const isDark = document.body.classList.contains("dark-mode");
      localStorage.setItem("theme", isDark ? "dark" : "light");
    });
  }
}

function initTechStackModal() {
  const modal = document.getElementById("techstack-modal");
  const openBtn = document.getElementById("view-all-tech");
  const closeBtn = document.getElementById("techstack-modal-close");
  const modalBody = document.getElementById("techstack-modal-body");
  const techStackContainer = document.getElementById("techstack-container");

  if (!modal || !openBtn || !closeBtn || !techStackContainer) return;

  modalBody.innerHTML = techStackContainer.innerHTML;

  const openModal = () => {
    modal.classList.add("active");
    lockScroll();
  };

  const closeModal = () => {
    window.scrollTo({ top: 0, behavior: "instant" });

    const elements = document.querySelectorAll(
      ".card, .section-title, .project-card",
    );
    elements.forEach((el) => {
      if (!el.closest(".techstack-modal")) {
        el.classList.remove("visible");
      }
    });

    const staggerItems = document.querySelectorAll(".stagger-item");
    staggerItems.forEach((el) => {
      el.style.animation = "none";
      el.offsetHeight;
      el.style.animation = null;
    });

    initScrollReveal();

    modal.classList.add("closing");

    setTimeout(() => {
      modal.classList.remove("active");
      modal.classList.remove("closing");
      unlockScroll();
    }, 400);
  };

  openBtn.addEventListener("click", openModal);
  closeBtn.addEventListener("click", closeModal);
}

function initProjectsModal() {
  const modal = document.getElementById("projects-modal");
  const btn = document.getElementById("view-all-projects");
  const closeBtn = document.getElementById("projects-modal-close");
  const modalBody = document.getElementById("projects-modal-body");
  const projectsContainer = document.getElementById("projects-grid");

  if (!modal || !btn || !closeBtn || !modalBody || !projectsContainer) return;

  btn.addEventListener("click", () => {
    modalBody.innerHTML = projectsContainer.innerHTML;
    modal.classList.add("active");
    lockScroll();
  });

  closeBtn.addEventListener("click", () => {
    window.scrollTo({ top: 0, behavior: "instant" });

    const elements = document.querySelectorAll(
      ".card, .section-title, .project-card",
    );
    elements.forEach((el) => {
      if (!el.closest(".techstack-modal")) {
        el.classList.remove("visible");
      }
    });

    const staggerItems = document.querySelectorAll(".stagger-item");
    staggerItems.forEach((el) => {
      el.style.animation = "none";
      el.offsetHeight;
      el.style.animation = null;
    });

    initScrollReveal();

    modal.classList.add("closing");

    setTimeout(() => {
      modal.classList.remove("active");
      modal.classList.remove("closing");
      unlockScroll();
      modalBody.innerHTML = "";
    }, 400);
  });
}

function initProjectPreviewModal() {
  const projectPreviewModal = document.getElementById("project-preview-modal");
  const projectPreviewImg = document.getElementById("project-preview-img");
  const projectPreviewClose = document.getElementById("project-preview-close");
  const projectPreviewOverlay = document.getElementById(
    "project-preview-overlay",
  );

  if (projectPreviewModal && projectPreviewImg) {
    document.body.addEventListener("click", (e) => {
      if (
        e.target.classList.contains("project-img") &&
        e.target.tagName === "IMG"
      ) {
        projectPreviewImg.src = e.target.src;
        projectPreviewModal.classList.add("active");
        lockScroll();
      }
    });

    const closeProjectPreviewModal = () => {
      projectPreviewModal.classList.remove("active");
      projectPreviewImg.src = "";

      const projectsModal = document.getElementById("projects-modal");
      const techstackModal = document.getElementById("techstack-modal");
      const isProjectsOpen =
        projectsModal && projectsModal.classList.contains("active");
      const isTechstackOpen =
        techstackModal && techstackModal.classList.contains("active");

      if (!isProjectsOpen && !isTechstackOpen) {
        unlockScroll();
      }
    };

    if (projectPreviewClose)
      projectPreviewClose.addEventListener("click", closeProjectPreviewModal);
    if (projectPreviewOverlay)
      projectPreviewOverlay.addEventListener("click", closeProjectPreviewModal);

    document.addEventListener("keydown", (e) => {
      if (
        e.key === "Escape" &&
        projectPreviewModal.classList.contains("active")
      ) {
        closeProjectPreviewModal();
      }
    });
  }
}

function initGalleryScroll() {
  const track = document.getElementById("gallery-track");
  const leftBtn = document.getElementById("gallery-scroll-left");
  const rightBtn = document.getElementById("gallery-scroll-right");

  if (!track || !leftBtn || !rightBtn) return;

  const updateGalleryScrollButtons = () => {
    const atStart = track.scrollLeft <= 10;
    const atEnd = track.scrollLeft + track.clientWidth >= track.scrollWidth - 10;

    // Only disable left if truly at start AND there's scrollable content
    if (atStart) {
      leftBtn.classList.add("disabled");
    } else {
      leftBtn.classList.remove("disabled");
    }

    // Only disable right if truly at end AND there's scrollable content
    if (atEnd && track.scrollWidth > track.clientWidth) {
      rightBtn.classList.add("disabled");
    } else if (track.scrollWidth <= track.clientWidth) {
      // No scrollable content at all — keep both visible but faded
      leftBtn.classList.add("disabled");
      rightBtn.classList.add("disabled");
    } else {
      rightBtn.classList.remove("disabled");
    }
  };

  leftBtn.addEventListener("click", () => {
    const item = track.querySelector(".gallery-item");
    const itemWidth = item ? item.offsetWidth + 14 : 234;
    track.scrollBy({ left: -itemWidth, behavior: "smooth" });
  });

  rightBtn.addEventListener("click", () => {
    const item = track.querySelector(".gallery-item");
    const itemWidth = item ? item.offsetWidth + 14 : 234;
    track.scrollBy({ left: itemWidth, behavior: "smooth" });
  });

  track.addEventListener("scroll", updateGalleryScrollButtons);
  window.addEventListener("resize", updateGalleryScrollButtons);

  // Wait for images to load before evaluating button state
  const images = track.querySelectorAll("img");
  let loadedCount = 0;
  const totalImages = images.length;

  if (totalImages === 0) {
    updateGalleryScrollButtons();
    return;
  }

  images.forEach((img) => {
    if (img.complete) {
      loadedCount++;
      if (loadedCount === totalImages) updateGalleryScrollButtons();
    } else {
      img.addEventListener("load", () => {
        loadedCount++;
        if (loadedCount === totalImages) updateGalleryScrollButtons();
      });
    }
  });

  // Also run immediately and after a short delay as fallback
  updateGalleryScrollButtons();
  setTimeout(updateGalleryScrollButtons, 500);
}

function initGalleryModal() {
  const modal = document.getElementById("gallery-modal");
  if (!modal) return;

  const modalImg = document.getElementById("gallery-modal-img");
  const modalCounter = document.getElementById("gallery-modal-counter");
  const closeBtn = document.getElementById("gallery-modal-close-btn");
  const overlay = document.getElementById("gallery-modal-close-bg");

  const prevBtn = document.getElementById("gallery-modal-prev");
  const nextBtn = document.getElementById("gallery-modal-next");

  const galleryItems = document.querySelectorAll(".gallery-item img");
  let currentIndex = 0;

  const updateModalContent = (index) => {
    const img = galleryItems[index];
    modalImg.src = img.getAttribute("src");

    if (modalCounter) {
      modalCounter.textContent = `${index + 1} / ${galleryItems.length}`;
    }

    if (prevBtn) {
      prevBtn.style.display = index === 0 ? "none" : "";
    }
    if (nextBtn) {
      nextBtn.style.display = index === galleryItems.length - 1 ? "none" : "";
    }
  };

  galleryItems.forEach((img, index) => {
    img.style.cursor = "pointer";

    img.addEventListener("click", () => {
      currentIndex = index;
      updateModalContent(currentIndex);
      modal.classList.add("active");
      lockScroll();
    });
  });

  if (prevBtn) {
    prevBtn.addEventListener("click", () => {
      if (currentIndex > 0) {
        currentIndex--;
        updateModalContent(currentIndex);
      }
    });
  }

  if (nextBtn) {
    nextBtn.addEventListener("click", () => {
      if (currentIndex < galleryItems.length - 1) {
        currentIndex++;
        updateModalContent(currentIndex);
      }
    });
  }

  const closeModal = () => {
    modal.classList.remove("active");
    unlockScroll();
  };

  closeBtn.addEventListener("click", closeModal);
  overlay.addEventListener("click", closeModal);

  document.addEventListener("keydown", (e) => {
    if (!modal.classList.contains("active")) return;

    if (e.key === "ArrowLeft") {
      if (currentIndex > 0) {
        currentIndex--;
        updateModalContent(currentIndex);
      }
      e.preventDefault();
    } else if (e.key === "ArrowRight") {
      if (currentIndex < galleryItems.length - 1) {
        currentIndex++;
        updateModalContent(currentIndex);
      }
      e.preventDefault();
    } else if (e.key === "Escape") {
      closeModal();
      e.preventDefault();
    }
  });
}

function initContactForm() {
  const form = document.getElementById("contact-form");
  if (!form) return;

  form.addEventListener("submit", async (e) => {
    e.preventDefault();

    const submitBtn = form.querySelector(".btn-submit");
    const originalText = submitBtn.textContent;
    submitBtn.textContent = "Sending...";
    submitBtn.disabled = true;

    const formData = {
      name: form.querySelector("#form-name").value.trim(),
      email: form.querySelector("#form-email").value.trim(),
      message: form.querySelector("#form-message").value.trim(),
    };

    if (!formData.name || !formData.email || !formData.message) {
      showToast("Please fill in all required fields.", "error");
      submitBtn.textContent = originalText;
      submitBtn.disabled = false;
      return;
    }

    try {
      try {
        await fetch(
          "http://localhost/JARANILLA_WILLY_WEBSYS_PORTFOLIO/process.php",
          {
            method: "POST",
            headers: {
              "Content-Type": "application/json",
            },
            body: JSON.stringify(formData),
          },
        );
      } catch (dbError) {
        console.warn("Local DB not available:", dbError);
      }

      await emailjs.send("service_vsortjc", "template_kos81ee", {
        from_name: formData.name,
        from_email: formData.email,
        message: formData.message,
        reply_to: formData.email,
      });

      showToast("Message sent successfully!", "success");
      form.reset();
    } catch (err) {
      console.error(err);
      showToast("An error occurred while sending the message.", "error");
    } finally {
      submitBtn.textContent = originalText;
      submitBtn.disabled = false;
    }
  });
}

function initChatbot() {
  const toggleBtn = document.getElementById("chat-toggle-btn");
  const closeBtn = document.getElementById("close-chat-btn");
  const chatWindow = document.getElementById("chat-window");
  const chatInput = document.getElementById("chat-input");
  const chatSendBtn = document.getElementById("chat-send-btn");
  const charCount = document.getElementById("chat-char-count");
  const chatBody = document.getElementById("chat-body");

  if (!toggleBtn || !chatWindow) return;

  toggleBtn.addEventListener("click", () => {
    chatWindow.classList.toggle("active");
    if (chatWindow.classList.contains("active")) {
      chatInput.focus();
    }
  });

  closeBtn.addEventListener("click", () => {
    chatWindow.classList.remove("active");
  });

  chatInput.addEventListener("input", () => {
    const len = chatInput.value.length;
    charCount.textContent = `${len}/1000`;
  });

  const sendMessage = () => {
    const text = chatInput.value.trim();
    if (!text) return;

    // Add user message
    const msgDiv = document.createElement("div");
    msgDiv.className = "chat-message user-message";
    msgDiv.innerHTML = `
      <div class="message-content-wrapper">
        <span class="message-author">You</span>
        <div class="message-content">
          <p>${text.replace(/</g, "&lt;").replace(/>/g, "&gt;")}</p>
        </div>
      </div>
    `;
    chatBody.appendChild(msgDiv);
    chatInput.value = "";
    charCount.textContent = "0/1000";
    chatBody.scrollTop = chatBody.scrollHeight;

    // Show typing indicator
    const typingDiv = document.createElement("div");
    typingDiv.className = "chat-message bot-message typing-message";
    typingDiv.innerHTML = `
      <img src="gallery/7.jpg" alt="Willy Jaranilla" class="chat-avatar">
      <div class="message-content-wrapper">
        <span class="message-author">Willy Jaranilla</span>
        <div class="typing-indicator">
          <div class="typing-dot"></div>
          <div class="typing-dot"></div>
          <div class="typing-dot"></div>
        </div>
      </div>
    `;
    chatBody.appendChild(typingDiv);
    chatBody.scrollTop = chatBody.scrollHeight;

    // Fetch response from PHP backend
    fetch("/api/chat_api.php", {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ message: text })
    })
    .then(res => res.json())
    .then(data => {
      typingDiv.remove();
      const botDiv = document.createElement("div");
      botDiv.className = "chat-message bot-message";
      botDiv.innerHTML = `
        <img src="gallery/7.jpg" alt="Willy Jaranilla" class="chat-avatar">
        <div class="message-content-wrapper">
          <span class="message-author">Willy Jaranilla</span>
          <div class="message-content">
            <p>${data.reply ? data.reply.replace(/\n/g, "<br>") : "Sorry, I didn't get that."}</p>
          </div>
        </div>
      `;
      chatBody.appendChild(botDiv);
      chatBody.scrollTop = chatBody.scrollHeight;
    })
    .catch(err => {
      console.error(err);
      typingDiv.remove();
      const botDiv = document.createElement("div");
      botDiv.className = "chat-message bot-message";
      botDiv.innerHTML = `
        <img src="gallery/7.jpg" alt="Willy Jaranilla" class="chat-avatar">
        <div class="message-content-wrapper">
          <span class="message-author">System</span>
          <div class="message-content">
            <p>Oops! Something went wrong connecting to the server.</p>
          </div>
        </div>
      `;
      chatBody.appendChild(botDiv);
      chatBody.scrollTop = chatBody.scrollHeight;
    });
  };

  chatSendBtn.addEventListener("click", sendMessage);
  chatInput.addEventListener("keypress", (e) => {
    if (e.key === "Enter") sendMessage();
  });
}
