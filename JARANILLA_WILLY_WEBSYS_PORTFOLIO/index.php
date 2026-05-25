<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Willy L. Jaranilla III | Web Portfolio</title>
  <style>

@import url("https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap");

/* Css Custom Properties Light Theme */
:root {

  --bg-page: white;
  --bg-card: white;
  --bg-card-hover: white;
  --text-primary: #000000;
  --text-secondary: #000000;
  --text-muted: #7c7c84;
  --bw-text: rgb(0, 0, 0);
  --accent: #000000;
  --accent-light: black;
  --accent-bg: rgba(0, 0, 0, 0.08);
  --border-color: rgba(0, 0, 0, 0.1);


  --pill-frontend-bg: white;
  --pill-frontend-text: black;
  --pill-backend-bg: white;
  --pill-backend-text: black;
  --pill-database-bg: white;
  --pill-database-text: black;
  --pill-tools-bg: white;
  --pill-tools-text: black;

  --radius-sm: 8px;
  --radius-md: 12px;
  --radius-lg: 16px;
  --radius-xl: 20px;
  --radius-full: 9999px;
  --transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  --max-width: 1200px;

  --space-xs: 4px;
  --space-sm: 8px;
  --space-md: 16px;
  --space-lg: 24px;
  --space-xl: 32px;
  --space-2xl: 48px;

  --btn-primary-bg: #000000;
  --btn-primary-text: #ffffff;
  --btn-primary-hover-bg: #000000;
  --btn-secondary-bg: var(--bg-card);
  --btn-secondary-text: #111111;
  --btn-secondary-hover-bg: #000000;
  --btn-secondary-border: rgba(0, 0, 0, 0.15);
  --btn-secondary-hover-border: #111111;
}

/* Dark Theme */
body.dark-mode {
  --bg-page: #000000;
  --bg-card: #0f0f0f;
  --bg-card-hover: #0a0a0a;
  --text-primary: #ffffff;
  --text-secondary: #ffffff;
  --text-muted: #71717a;
  --bw-text: rgb(255, 255, 255);
  --accent: #ffffff;
  --accent-light: #e4e4e7;
  --accent-bg: rgba(0, 0, 0, 0.1);
  --border-color: #29292a;

  --pill-frontend-bg: rgba(255, 255, 255, 0.08);
  --pill-frontend-text: #ffffff;
  --pill-backend-bg: rgba(255, 255, 255, 0.08);
  --pill-backend-text: #ffffff;
  --pill-database-bg: rgba(255, 255, 255, 0.08);
  --pill-database-text: #ffffff;
  --pill-tools-bg: rgba(255, 255, 255, 0.08);
  --pill-tools-text: #ffffff;

  --btn-primary-bg: #ffffff;
  --btn-primary-text: #000000;
  --btn-primary-hover-bg: #e4e4e7;
  --btn-secondary-bg: #000000;
  --btn-secondary-text: #ffffff;
  --btn-secondary-hover-bg: #101010;
  --btn-secondary-border: #1e1e1e;
  --btn-secondary-hover-border: #ffffff;
}

*,
*::before,
*::after {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

html {
  scroll-behavior: smooth;
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
}

body {
  font-family: "Inter", "Segoe UI", "Inter", sans-serif;
  background-color: var(--bg-page);
  color: var(--text-primary);
  line-height: 1.6;
  transition: background-color var(--transition), color var(--transition);
  overflow-x: hidden;
}

a {
  color: var(--accent);
  text-decoration: none;
  transition: color var(--transition);
}

a:hover {
  color: var(--accent-light);
}

img {
  max-width: 100%;
  height: auto;
  display: block;
}

.container {
  max-width: var(--max-width);
  margin: 0 auto;
  padding: var(--space-lg);
}

.contact-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: var(--space-xl);
}

@media (max-width: 768px) {
  .contact-grid {
    grid-template-columns: 1fr;
    gap: 64px;
  }
}

.card {
  background: var(--bg-card);
  border-radius: 0;
  padding: var(--space-xl);
  transition: background-color var(--transition), transform var(--transition);
  border: 1px solid var(--border-color);
}

.card p {
  margin-bottom: 1rem;
}

.card p:last-child {
  margin-bottom: 0;
}



.card,
.section-title,
.projects-grid .project-card {
  opacity: 0;
  transform: translateY(24px);
  transition: opacity 0.6s cubic-bezier(0.4, 0, 0.2, 1), transform 0.6s cubic-bezier(0.4, 0, 0.2, 1), background-color var(--transition);
}

.card.visible,
.section-title.visible,
.projects-grid .project-card.visible {
  opacity: 1;
  transform: translateY(0);
}

/* Page Grid Layout */
.page-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: var(--space-lg);
  max-width: var(--max-width);
  margin: 0 auto;
  padding: var(--space-xl);
}

@media (max-width: 768px) {
  .page-grid {
    grid-template-columns: 1fr;
    padding: var(--space-lg);
  }
}

.full-width {
  grid-column: 1 / -1;
}

/* Section Titles */
.section-title {
  font-size: 1.5rem;
  font-weight: 800;
  color: var(--bw-text);
  margin-bottom: 7px;
  display: flex;
  align-items: center;
  gap: var(--space-sm);
}

.section-title .icon {
  width: 28px;
  height: 28px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: var(--accent-bg);
  border-radius: var(--radius-sm);
  color: var(--accent);
  font-size: 1rem;
}

/* Header */
.header-card {
  display: flex;
  align-items: center;
  gap: var(--space-xl);
  position: relative;
  padding: var(--space-xl) var(--space-2xl);
  background: transparent;
  border: none;
}

@media (max-width: 768px) {
  .header-card {
    flex-direction: column;
    text-align: center;
  }
}

.header-card .profile-img {
  width: 160px;
  height: 160px;
  border-radius: 0;
  object-fit: cover;
  border: 4px solid transparent;
}

body.dark-mode .header-card .profile-img {
  border-color: var(--accent-bg);
}

.header-info {
  flex: 1;
}

.header-info h1 {
  font-size: 1.8rem;
  font-weight: 800;
  letter-spacing: -0.02em;
  margin-bottom: var(--space-xs);
}

.header-info .location {
  display: flex;
  align-items: center;
  gap: 6px;
  color: var(--bw-text);
  font-weight: 500;
  font-size: 0.9rem;
  margin-bottom: var(--space-xs);
}

@media (max-width: 768px) {
  .header-info .location {
    justify-content: center;
  }
}

.header-info .location svg {
  width: 16px;
  height: 16px;
  color: var(--bw-text);
}

.header-info .job-title {
  color: var(--accent);
  font-weight: 600;
  font-size: 1rem;
  margin-bottom: var(--space-md);
}

.header-actions {
  display: flex;
  gap: var(--space-sm);
  flex-wrap: wrap;
}

@media (max-width: 768px) {
  .header-actions {
    justify-content: center;
  }
}

.btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 12px 24px;
  border-radius: var(--radius-sm);
  font-size: 0.95rem;
  font-weight: 600;
  font-family: inherit;
  cursor: pointer;
  transition: all var(--transition);
  border: none;
  text-decoration: none;
}

.btn-primary {
  background: var(--btn-primary-bg);
  color: var(--btn-primary-text);
  border: 1px solid var(--btn-primary-bg);
}

.btn-primary:hover {
  color: var(--btn-primary-text);
  transform: translateY(-2px);
}

.btn-secondary {
  background: var(--btn-secondary-bg);
  color: var(--btn-secondary-text);
  border: 1px solid var(--btn-secondary-border);
}

.btn-secondary:hover {
  color: var(--btn-secondary-text);
  transform: translateY(-2px);
}

/* Theme Toggle */
.theme-toggle {
  position: absolute;
  top: var(--space-lg);
  right: var(--space-xl);
  width: 44px;
  height: 24px;
  background: rgb(207, 212, 219);
  border-radius: 0%;
  border: none;
  cursor: pointer;
  display: flex;
  align-items: center;
  padding: 2px;
  transition: background var(--transition);
}

.theme-toggle:focus {
  outline: none;
}

.theme-toggle:focus-visible {
  outline: 2px solid var(--text-primary);
  outline-offset: 2px;
}

.theme-toggle .toggle-thumb {
  width: 20px;
  height: 20px;
  background: #ffffff;
  color: #626671;
  border-radius: 0%;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: transform var(--transition), background var(--transition);
  position: relative;
}

.sun-icon {
  position: absolute;
  opacity: 1;
  transition: opacity 0.2s;
  fill: currentcolor;
}

.moon-icon {
  position: absolute;
  opacity: 0;
  transition: opacity 0.2s;
  fill: currentcolor;
}

body.dark-mode .theme-toggle {
  background: #495365;
}

body.dark-mode .theme-toggle .toggle-thumb {
  background: #ffffff;
  color: #626671;
  transform: translateX(20px);
}

body.dark-mode .sun-icon {
  opacity: 0;
}

body.dark-mode .moon-icon {
  opacity: 1;
}

/* About Me */
.about-card p {
  color: var(--text-secondary);
  line-height: 1.8;
  font-size: 0.95rem;
}

/* Experience Timeline */
.timeline-container {
  position: relative;
  margin-top: 16px;
}

.timeline-container::before {
  content: '';
  position: absolute;
  left: 7px;
  top: 8px;
  bottom: 16px;
  width: 1px;
  background-color: var(--border-color);
  z-index: 1;
}

.timeline-item {
  position: relative;
  display: flex;
  align-items: flex-start;
  gap: 16px;
  margin-bottom: 8px;
  padding: 12px;
  margin-left: -12px;
  margin-right: -12px;
  border-radius: var(--radius-md);
  z-index: 2;
  transition: all var(--transition);
}

.timeline-item:last-child {
  margin-bottom: 0;
}

.timeline-marker {
  width: 15px;
  height: 15px;
  background-color: var(--bg-card);
  border: 2px solid var(--border-color);
  margin-top: 4px;
  flex-shrink: 0;
  transition: all var(--transition);
}

.timeline-item.active .timeline-marker {
  background-color: var(--text-primary);
  border-color: var(--text-primary);
  box-shadow: none;
}

.timeline-item:hover:not(.active) .timeline-marker {
  background-color: var(--text-primary);
  border-color: var(--text-primary);
  box-shadow: inset 0 0 0 2px var(--bg-card);
}

.timeline-content {
  flex: 1;
}

.timeline-role {
  font-weight: 700;
  font-size: 1.05rem;
  color: var(--text-primary);
  margin-bottom: 2px;
}

.timeline-company {
  font-size: 0.9rem;
  color: var(--text-secondary);
}

.timeline-year {
  font-size: 0.75rem;
  background-color: transparent;
  padding: 4px 8px;
  font-weight: 500;
}

body.dark-mode .timeline-year {
  background-color: transparent;
}

/* Tech Stack */
.techstack-category {
  margin-bottom: var(--space-lg);
}

.techstack-category:last-child {
  margin-bottom: 0;
}

.techstack-category h3 {
  font-size: 0.95rem;
  font-weight: bold;
  color: var(--bw-text);
  margin-bottom: var(--space-sm);
}

.techstack-pills {
  display: flex;
  flex-wrap: wrap;
  gap: var(--space-sm);
}

.pill {
  display: inline-flex;
  align-items: center;
  padding: 6px 14px;
  border-radius: 0%;
  font-size: 0.85rem;
  font-weight: normal;
  cursor: default;
}

.pill.frontend {
  background: var(--pill-frontend-bg);
  color: var(--pill-frontend-text);
}

.pill.backend {
  background: var(--pill-backend-bg);
  color: var(--pill-backend-text);
}

.pill.database {
  background: var(--pill-database-bg);
  color: var(--pill-database-text);
}

.pill.tools {
  background: var(--pill-tools-bg);
  color: var(--pill-tools-text);
}

body.dark-mode img[src*="GitHub"],
body.dark-mode img[src*="Next.js"] {
  filter: invert(1) brightness(2);
}

/* Achievements */
.achievements-list {
  list-style: none;
}

.achievements-list li {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: var(--space-md);
  padding: var(--space-md) 0;
  border-bottom: 1px solid var(--border-color);
  color: var(--text-secondary);
  font-size: 0.92rem;
  line-height: 1.6;
}

.achievements-list li:last-child {
  border-bottom: none;
  padding-bottom: 0;
}

.achievements-list li:first-child {
  padding-top: 0;
}

.achievements-list .trophy {
  flex-shrink: 0;
  width: 32px;
  height: 32px;
  background: var(--accent-bg);
  border-radius: var(--radius-sm);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1rem;
}

/* Social Links */
.social-section {
  padding: 0 var(--space-lg) var(--space-lg);
  max-width: var(--max-width);
  margin: 0 auto;
}

.social-description {
  color: var(--text-muted);
  font-size: 0.95rem;
  line-height: 1.6;
  margin-bottom: var(--space-xl);
}

.social-email-card {
  display: flex;
  align-items: center;
  gap: var(--space-md);
  margin-bottom: 24px;
  text-decoration: none;
}

.social-email-icon {
  width: 48px;
  height: 48px;
  border-radius: var(--radius-sm);
  background: #0d1627;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  transition: all var(--transition);
}

body:not(.dark-mode) .social-email-icon {
  background: #e6f0ff;
}

.social-email-card:hover .social-email-icon {
  background: #14223d;
}

body:not(.dark-mode) .social-email-card:hover .social-email-icon {
  background: #d1e3ff;
}

.social-email-info {
  display: flex;
  flex-direction: column;
}

.social-email-label {
  font-size: 0.75rem;
  font-weight: 700;
  text-transform: uppercase;
  color: var(--text-muted);
  letter-spacing: 0.5px;
  margin-bottom: 2px;
}

.social-email-text {
  font-size: 1rem;
  font-weight: 600;
  color: var(--bw-text);
}

.social-icons-row {
  display: flex;
  gap: var(--space-md);
  flex-wrap: wrap;
}

.social-icon-box {
  width: 48px;
  height: 48px;
  border-radius: var(--radius-sm);
  background: #0d1627;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  transition: all var(--transition);
}

body:not(.dark-mode) .social-icon-box {
  background: #e6f0ff;
}

.social-icon-box:hover {
  background: #14223d;
}

body:not(.dark-mode) .social-icon-box:hover {
  background: #d1e3ff;
}

/* Projects */
.projects-section {
  padding: 0 var(--space-lg);
  max-width: var(--max-width);
  margin: 0 auto var(--space-lg);
}

.projects-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
  gap: var(--space-lg);
}

.project-card {
  background: var(--bg-card);
  border-radius: 0;
  overflow: hidden;
  border: 1px solid var(--border-color);
  transition: all var(--transition);
}

.project-card .project-img {
  width: 100%;
  height: 220px;
  object-fit: cover;
  object-position: top;
  transition: transform 0.5s ease;
  display: block;
}

.project-card .project-img-wrapper {
  overflow: hidden;
  position: relative;
  border-bottom: 1px solid var(--border-color);
  background: #f1f5f9;
  padding-top: 24px;
}

body.dark-mode .project-card .project-img-wrapper {
  background: #000000;
}

.project-card .project-img-wrapper::before {
  content: "";
  position: absolute;
  top: 8px;
  left: 12px;
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: #ff5f56;
  box-shadow: 14px 0 0 #ffbd2e, 28px 0 0 #27c93f;
}

.project-card .project-body {
  padding: var(--space-lg);
}

.project-card .project-title {
  font-size: 1.1rem;
  font-weight: 700;
  margin-bottom: var(--space-sm);
  color: var(--text-primary);
}

.project-card .project-desc {
  color: var(--text-secondary);
  font-size: 0.88rem;
  line-height: 1.6;
  margin-bottom: var(--space-md);
}

.project-card .project-tags {
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
}

.project-card .project-tag {
  display: inline-block;
  padding: 4px 10px;
  border-radius: var(--radius-full);
  font-size: 0.75rem;
  font-weight: 500;
  background: var(--accent-bg);
  color: var(--accent);
}

/* Gallery Section */
.gallery-section {
  padding: 0 var(--space-lg) var(--space-lg);
  max-width: 960px;
  margin: 0 auto;
}

.gallery-track {
  display: flex;
  gap: 14px;
  overflow-x: auto;
  padding: 16px 2px;
  scroll-behavior: smooth;
  scroll-snap-type: x mandatory;
  -ms-overflow-style: none;
  scrollbar-width: none;
}

.gallery-track::-webkit-scrollbar {
  display: none;
}

.gallery-item {
  flex-shrink: 0;
  width: calc((100% - 56px) / 5);
  height: auto;
  aspect-ratio: 3 / 4;
  border-radius: 0;
  overflow: hidden;
  position: relative;
  scroll-snap-align: start;
}

@media (max-width: 992px) {
  .gallery-item {
    width: calc((100% - 42px) / 4);
  }
}

@media (max-width: 768px) {
  .gallery-item {
    width: calc((100% - 28px) / 3);
  }
}

@media (max-width: 480px) {
  .gallery-item {
    width: calc((100% - 14px) / 2);
  }
}

.gallery-item img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform var(--transition);
  cursor: pointer;
}

.gallery-item:hover img {
  transform: scale(1.08);
}

.gallery-item::after {
  content: "";
  position: absolute;
  inset: 0;
  background: linear-gradient(to top, rgba(0, 0, 0, 0.2), transparent);
  border-radius: 0;
  pointer-events: none;
}

.nav-btn {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  background: rgba(255, 255, 255, 0.9);
  border: 1px solid var(--border-color);
  border-radius: 0;
  width: 44px;
  height: 44px;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  color: #111;
  z-index: 10;
  transition: all 0.2s ease;
}

.nav-btn.disabled {
  opacity: 0.6 !important;
  pointer-events: none !important;
  cursor: default !important;
}

body.dark-mode .nav-btn {
  background: rgba(30, 41, 59, 0.9);
  color: #fff;
}

.nav-btn:hover {
  transform: translateY(-50%) scale(1.05);
}

.prev-btn {
  left: 4px;
}

.next-btn {
  right: 4px;
}

/* Contact Form */
.contact-section {
  padding: 0 var(--space-lg) var(--space-lg);
  max-width: var(--max-width);
  margin: 0 auto;
}

.contact-card {
  background: var(--bg-card);
  border-radius: 0;
  border: 1px solid var(--border-color);
  padding: var(--space-2xl);
  transition: background-color var(--transition);
}

.contact-form {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: var(--space-md);
}

.contact-form .full {
  grid-column: 1 / -1;
}

.form-group {
  display: flex;
  flex-direction: column;
  position: relative;
  margin-bottom: 12px;
}

.form-group label {
  position: absolute;
  top: 14px;
  left: 12px;
  font-size: 0.92rem;
  font-weight: 500;
  color: var(--text-muted);
  background-color: transparent;
  padding: 0 4px;
  pointer-events: none;
  transition: all 0.2s ease-in-out;
  text-transform: none;
  letter-spacing: normal;
}

.form-group input:focus~label,
.form-group input:not(:placeholder-shown)~label,
.form-group textarea:focus~label,
.form-group textarea:not(:placeholder-shown)~label {
  top: -8px;
  font-size: 0.75rem;
  font-weight: 600;
  color: var(--accent);
  background-color: var(--bg-card);
}

.form-group input,
.form-group textarea {
  padding: 12px 16px;
  border-radius: var(--radius-md);
  border: 1px solid var(--border-color);
  background: var(--bg-page);
  color: var(--text-primary);
  font-family: inherit;
  font-size: 0.92rem;
  transition: all var(--transition);
  outline: none;
}

.form-group input:focus,
.form-group textarea:focus,
.form-group input:not(:placeholder-shown),
.form-group textarea:not(:placeholder-shown) {
  border-color: var(--accent);
  background: var(--bg-card);
}

.form-group textarea {
  resize: vertical;
  min-height: 200px;
}

.gallery-modal {
  display: none;
  position: fixed;
  inset: 0;
  z-index: 9999;
  align-items: center;
  justify-content: center;
}

.gallery-modal.active {
  display: flex !important;
  animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
  from {
    opacity: 0;
  }

  to {
    opacity: 1;
  }
}

.gallery-modal-overlay {
  position: absolute;
  inset: 0;
  background: rgba(15, 15, 15, 0.95);
  backdrop-filter: blur(5px);
}

.gallery-modal-header {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 20px 24px;
  z-index: 10002;
}

.gallery-modal-counter {
  color: #fff;
  font-size: 1rem;
  font-weight: 500;
  background: rgba(255, 255, 255, 0.1);
  padding: 6px 12px;
  border-radius: var(--radius-sm);
}

.gallery-modal-close {
  background: none;
  border: none;
  font-size: 2rem;
  cursor: pointer;
  color: #fff;
  line-height: 1;
  transition: opacity 0.2s;
  z-index: 10;
}

.gallery-modal-close:hover {
  opacity: 0.7;
}

.gallery-modal-image-container {
  position: relative;
  width: 90%;
  max-width: 1200px;
  height: 80vh;
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 10001;
}

#gallery-modal-img {
  max-width: 100%;
  max-height: 100%;
  object-fit: contain;
}

.modal-nav-btn {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  background: rgba(255, 255, 255, 0.1);
  color: #fff;
  border: none;
  border-radius: 0;
  width: 48px;
  height: 48px;
  font-size: 1.5rem;
  cursor: pointer;
  z-index: 10002;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s ease;
}

.modal-nav-btn:hover {
  background: rgba(255, 255, 255, 0.2);
  transform: translateY(-50%) scale(1.05);
}

.prev-modal {
  left: 24px;
}

.next-modal {
  right: 24px;
}

.gallery-modal-hint {
  position: absolute;
  bottom: 24px;
  left: 50%;
  transform: translateX(-50%);
  color: rgba(255, 255, 255, 0.6);
  font-size: 0.85rem;
  z-index: 10002;
}

@media (max-width: 768px) {
  .modal-nav-btn {
    width: 40px;
    height: 40px;
    font-size: 1.2rem;
  }

  .prev-modal {
    left: 12px;
  }

  .next-modal {
    right: 12px;
  }

  .gallery-modal-hint {
    display: none;
  }
}

/* Footer */
.footer {
  text-align: center;
  padding: 24px;
  color: var(--bw-text);
  font-size: 0.875rem;
  font-weight: 500;
}

/* Added from index.php inline styles */
.header-title-wrapper {
  display: flex;
  align-items: center;
  gap: 6px;
  margin-bottom: var(--space-xs);
}
.header-title {
  margin-bottom: 0;
}
.job-title {
  color: var(--bw-text);
  font-weight: 500;
  margin-bottom: 0;
}
.header-actions {
  margin-top: 14px;
}
.pill img {
  width: 18px;
  height: 18px;
  margin-right: 8px;
}
.error-msg {
  color: var(--text-muted);
  grid-column: 1/-1;
  text-align: center;
}
.gallery-section {
  position: relative;
}
.contact-card {
  padding: var(--space-2xl) var(--space-xl);
}
.social-container {
  display: flex;
  flex-direction: column;
  height: 100%;
}
.social-links-wrapper {
  margin-top: auto;
  margin-bottom: 72px;
}
.social-email-icon img, .social-icon-box img {
  width: 24px;
  height: 24px;
  object-fit: contain;
}
.form-submit-wrapper {
  text-align: right;
}

</style>
</head>

<body>

  <div class="page-grid">
        <div class="card header-card full-width" id="header">
      <img src="profile/profilepic.png" alt="Willy Jaranilla" class="profile-img" />
      <div class="header-info">
        <div class="header-title-wrapper">
          <h1 class="header-title">Willy L. Jaranilla III</h1>
          <svg aria-label="Verified" fill="#1d9bf0" height="30" role="img" viewBox="0 0 40 40" width="30"><path d="M20.396 11c-.018-.646-.215-1.275-.57-1.816-.354-.54-.852-.972-1.438-1.246.223-.607.27-1.264.14-1.897-.131-.634-.437-1.218-.882-1.687-.47-.445-1.053-.75-1.687-.882-.633-.13-1.29-.083-1.897.14-.273-.587-.704-1.086-1.245-1.44S11.647 1.62 11 1.604c-.646.017-1.273.213-1.813.568s-.969.854-1.24 1.44c-.608-.223-1.267-.272-1.902-.14-.635.13-1.22.436-1.69.882-.445.47-.749 1.055-.878 1.688-.13.633-.08 1.29.144 1.896-.587.274-1.087.705-1.443 1.245-.356.54-.555 1.17-.574 1.817.02.647.218 1.276.574 1.817.356.54.856.972 1.443 1.245-.224.606-.274 1.263-.144 1.896.13.634.433 1.218.877 1.688.47.443 1.054.747 1.687.878.633.132 1.29.084 1.897-.136.274.586.705 1.084 1.246 1.439.54.354 1.17.551 1.816.569.647-.016 1.276-.213 1.817-.567s.972-.854 1.245-1.44c.604.239 1.266.296 1.903.164.636-.132 1.22-.447 1.68-.907.46-.46.776-1.044.908-1.681s.075-1.299-.165-1.903c.586-.274 1.084-.705 1.439-1.246.354-.54.551-1.17.569-1.816zM9.662 14.85l-3.429-3.428 1.293-1.302 2.072 2.072 4.4-4.794 1.347 1.246z"></path></svg>
        </div>
        <div class="location">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
          Caloocan, Philippines
        </div>
        <div class="job-title">BSIT Student \ Full-Stack Developer</div>
        <div class="header-actions">  
          <a href="pdf/JARANILLA CV.pdf?v=<?= filemtime('pdf/JARANILLA CV.pdf') ?>" target="_blank" class="btn btn-primary" id="btn-resume">
            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
            View Resume
          </a>
          <a href="#contact" class="btn btn-secondary" id="btn-email">
            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg>
            Send Email
          </a>
        </div>
      </div>
      <button class="theme-toggle" id="theme-toggle" aria-label="Toggle dark mode">
        <span class="toggle-thumb">
          <svg class="sun-icon" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>
          <svg class="moon-icon" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>
        </span>
      </button>
    </div>

        <div class="card" id="about">
      <div class="section-title">
        About
      </div>
      <p>I am a third-year Bachelor of Science in Information Technology student at STI College Fairview with a strong interest in creating digital solutions that are simple, efficient, and user-friendly. I enjoy turning business ideas into clean and functional systems that solve real-world problems.</p>
      <p>As a hard of hearing person, I have developed a strong attention to detail and a visual way of thinking. This helps me create organized, readable code, and design interfaces that are clear and easy to use. I value clear communication and thoughtful design when building software.</p>
      <p>My goal is to continue improving my skills in web development and build a remote career where I can work with people from different parts of the world. I am passionate about technology and excited to keep learning and growing in the field.</p>
    </div>

        <div class="card" id="experience">
      <div class="section-title">
        Experience
      </div>
      
      <div class="timeline-container">
        <div class="timeline-item active">
          <div class="timeline-marker"></div>
          <div class="timeline-content">
            <div class="timeline-role">BS Infromation Technology</div>
            <div class="timeline-company">STI College Fairview</div>
          </div>
          <div class="timeline-year">2023-Present</div>
        </div>

        <div class="timeline-item">
          <div class="timeline-marker"></div>
          <div class="timeline-content">
            <div class="timeline-role">Capstone 1</div>
            <div class="timeline-company">Online Ordering with Inventory Management System for Motolectron - North Caloocan</div>
          </div>
          <div class="timeline-year">2026</div>
        </div>

        <div class="timeline-item">
          <div class="timeline-marker"></div>
          <div class="timeline-content">
            <div class="timeline-role">Mini Capstone</div>
            <div class="timeline-company">Computerized Sales and Inventory System for 4Sisters Store</div>
          </div>
          <div class="timeline-year">2025</div>
        </div>

        <div class="timeline-item">
          <div class="timeline-marker"></div>
          <div class="timeline-content">
            <div class="timeline-role">Technopreneurship</div>
            <div class="timeline-company">BrowsiBuy</div>
          </div>
          <div class="timeline-year">2025</div>
        </div>

        <div class="timeline-item">
          <div class="timeline-marker"></div>
          <div class="timeline-content">
            <div class="timeline-role">Hello World!</div>
            <div class="timeline-company">Wrote my first line of code</div>
          </div>
          <div class="timeline-year">2023</div>
        </div>
      </div>
    </div>

        <div class="card" id="techstack">
      <div class="section-title">
        Tech Stack
      </div>
      <div id="techstack-container">
        <div class="techstack-category">
          <h3>Frontend</h3>
          <div class="techstack-pills">
            <span class="pill frontend"><img src="icons/HTML5.svg" alt="HTML5 icon">HTML5</span>
            <span class="pill frontend"><img src="icons/CSS3.svg" alt="CSS3 icon">CSS3</span>
            <span class="pill frontend"><img src="icons/JavaScript.svg" alt="JavaScript icon">JavaScript</span>
            <span class="pill frontend"><img src="icons/TypeScript.svg" alt="TypeScript icon">TypeScript</span>
            <span class="pill frontend"><img src="icons/React.svg" alt="React icon">React</span>
            <span class="pill frontend"><img src="icons/Next.js.svg" alt="Next.js icon">Next.js</span>
            <span class="pill frontend"><img src="icons/Tailwind CSS.svg" alt="Tailwind CSS icon">Tailwind CSS</span>
            <span class="pill frontend"><img src="icons/Bootstrap.svg" alt="Bootstrap icon">Bootstrap</span>
          </div>
        </div>
        <div class="techstack-category">
          <h3>Backend</h3>
          <div class="techstack-pills">
            <span class="pill backend"><img src="icons/Csharp.svg" alt="C# icon">C#</span>
            <span class="pill backend"><img src="icons/Net core.svg" alt=".NET Core icon">.NET Core</span>
            <span class="pill backend"><img src="icons/PHP.svg" alt="PHP icon">PHP</span>
            <span class="pill backend"><img src="icons/Python.svg" alt="Python icon">Python</span>
            <span class="pill backend"><img src="icons/Node.js.svg" alt="Node.js icon">Node.js</span>
            <span class="pill backend"><img src="icons/Java.svg" alt="Java icon">Java</span>
          </div>
        </div>
        <div class="techstack-category">
          <h3>Database</h3>
          <div class="techstack-pills">
            <span class="pill database"><img src="icons/SQL Server.svg" alt="SQL Server icon">SQL Server</span>
            <span class="pill database"><img src="icons/MongoDB.svg" alt="MongoDB icon">MongoDB</span>
          </div>
        </div>
        <div class="techstack-category">
          <h3>Tools</h3>
          <div class="techstack-pills">
            <span class="pill tools"><img src="icons/Git.svg" alt="Git icon">Git</span>
            <span class="pill tools"><img src="icons/GitHub.svg" alt="GitHub icon">GitHub</span>
            <span class="pill tools"><img src="icons/Visual Studio Code.svg" alt="VS Code icon">VS Code</span>
            <span class="pill tools"><img src="icons/Visual Studio.svg" alt="Visual Studio icon">Visual Studio</span>
            <span class="pill tools"><img src="icons/Discord.svg" alt="Discord icon">Discord</span>
            <span class="pill tools"><img src="icons/Linux.svg" alt="Linux icon">Linux</span>
            <span class="pill tools"><img src="icons/Google Antigravity.svg" alt="Google Antigravity IDE icon">Antigravity IDE</span>
          </div>
        </div>
      </div>

      </div>

        <div class="card" id="achievements">
      <div class="section-title">
        Achievements
      </div>
      <ul class="achievements-list">
        <li>
          <div class="timeline-content">
            <div class="timeline-role">Champion in Codefest</div>
            <div class="timeline-company">STI Fairview Tagisan ng Talino</div>
          </div>
          <div class="timeline-year">2026</div>
        </li>
        <li>
          <div class="timeline-content">
            <div class="timeline-role">Advanced Database Expert</div>
            <div class="timeline-company">Advanced Database Systems</div>
          </div>
          <div class="timeline-year">2025</div>
        </li>
        <li>
          <div class="timeline-content">
            <div class="timeline-role">Java Fundamentals</div>
            <div class="timeline-company">Computer Programming 2</div>
          </div>
          <div class="timeline-year">2024</div>
        </li>
        <li>
          <div class="timeline-content">
            <div class="timeline-role">Green Army Brigade</div>
            <div class="timeline-company">Million Trees Foundation Inc.</div>
          </div>
          <div class="timeline-year">2024</div>
        </li>
      </ul>
    </div>

  </div>

    <section class="projects-section" id="projects">
    <h2 class="section-title">
      Projects
    </h2>
    <div class="projects-grid" id="projects-grid">
      <div class="project-card">
        <div class="project-img-wrapper">
          <img src="projects/project1.jpg" alt="Motolectron" class="project-img" loading="lazy" />
        </div>
        <div class="project-body">
          <h3 class="project-title">Motolectron</h3>
          <p class="project-desc">A motorcycle parts e-commerce platform with inventory management, user authentication, and a streamlined checkout experience.</p>
          <div class="project-tags">
            <span class="project-tag">HTML</span>
            <span class="project-tag">CSS</span>
            <span class="project-tag">JavaScript</span>
            <span class="project-tag">PHP</span>
            <span class="project-tag">MySQL</span>
          </div>
        </div>
      </div>
      
      <div class="project-card">
        <div class="project-img-wrapper">
          <img src="projects/project2.jpg" alt="4Sisters Food Hub" class="project-img" loading="lazy" />
        </div>
        <div class="project-body">
          <h3 class="project-title">4Sisters Food Hub</h3>
          <p class="project-desc">A restaurant ordering system with real-time menu updates, order tracking, and an admin dashboard for managing daily operations.</p>
          <div class="project-tags">
            <span class="project-tag">React</span>
            <span class="project-tag">Node.js</span>
            <span class="project-tag">Express</span>
            <span class="project-tag">MongoDB</span>
          </div>
        </div>
      </div>
      
      <div class="project-card">
        <div class="project-img-wrapper">
          <img src="projects/project3.jpg" alt="VibeStudy" class="project-img" loading="lazy" />
        </div>
        <div class="project-body">
          <h3 class="project-title">VibeStudy</h3>
          <p class="project-desc">An interactive study companion app featuring a Pomodoro timer, ambient soundscapes, and task management for productive study sessions.</p>
          <div class="project-tags">
            <span class="project-tag">HTML</span>
            <span class="project-tag">CSS</span>
            <span class="project-tag">JavaScript</span>
            <span class="project-tag">Firebase</span>
          </div>
        </div>
      </div>
      
      <div class="project-card">
        <div class="project-img-wrapper">
          <img src="projects/project4.jpg" alt="DevPortfolio Builder" class="project-img" loading="lazy" />
        </div>
        <div class="project-body">
          <h3 class="project-title">DevPortfolio Builder</h3>
          <p class="project-desc">A drag-and-drop portfolio generator that lets developers create stunning personal websites without writing code.</p>
          <div class="project-tags">
            <span class="project-tag">React</span>
            <span class="project-tag">Tailwind CSS</span>
            <span class="project-tag">Node.js</span>
            <span class="project-tag">PostgreSQL</span>
          </div>
        </div>
      </div>
      
      <div class="project-card">
        <div class="project-img-wrapper">
          <img src="projects/project5.jpg" alt="TaskFlow API" class="project-img" loading="lazy" />
        </div>
        <div class="project-body">
          <h3 class="project-title">TaskFlow API</h3>
          <p class="project-desc">A RESTful task management API with JWT authentication, role-based access control, and real-time WebSocket notifications.</p>
          <div class="project-tags">
            <span class="project-tag">PHP</span>
            <span class="project-tag">Laravel</span>
            <span class="project-tag">MySQL</span>
            <span class="project-tag">REST API</span>
          </div>
        </div>
      </div>
      
      <div class="project-card">
        <div class="project-img-wrapper">
          <img src="projects/project6.jpg" alt="CloudChat" class="project-img" loading="lazy" />
        </div>
        <div class="project-body">
          <h3 class="project-title">CloudChat</h3>
          <p class="project-desc">A real-time messaging application with end-to-end encryption, file sharing, and group chat functionality.</p>
          <div class="project-tags">
            <span class="project-tag">React</span>
            <span class="project-tag">Firebase</span>
            <span class="project-tag">WebSocket</span>
            <span class="project-tag">Tailwind CSS</span>
          </div>
        </div>
      </div>
    </div>
  </section>
    <section class="gallery-section" id="gallery">
    <h2 class="section-title">
      Gallery
    </h2>
    
    <button id="gallery-scroll-left" class="nav-btn prev-btn">❮</button>

    <div class="gallery-track" id="gallery-track">
      <div class="gallery-item"><img src="gallery/1.jpg" alt="" loading="lazy" /></div>
      <div class="gallery-item"><img src="gallery/2.jpg" alt="" loading="lazy" /></div>
      <div class="gallery-item"><img src="gallery/3.jpg" alt="" loading="lazy" /></div>
      <div class="gallery-item"><img src="gallery/4.jpg" alt="" loading="lazy" /></div>
      <div class="gallery-item"><img src="gallery/5.jpg" alt="" loading="lazy" /></div>
      <div class="gallery-item"><img src="gallery/6.jpg" alt="" loading="lazy" /></div>
      <div class="gallery-item"><img src="gallery/7.jpg" alt="" loading="lazy" /></div>
      <div class="gallery-item"><img src="gallery/8.jpg" alt="" loading="lazy" /></div>
      <div class="gallery-item"><img src="gallery/9.jpg" alt="" loading="lazy" /></div>
      <div class="gallery-item"><img src="gallery/10.jpg" alt="" loading="lazy" /></div>
      <div class="gallery-item"><img src="gallery/11.jpg" alt="" loading="lazy" /></div>
      <div class="gallery-item"><img src="gallery/12.jpg" alt="" loading="lazy" /></div>
      <div class="gallery-item"><img src="gallery/13.jpg" alt="" loading="lazy" /></div>
      <div class="gallery-item"><img src="gallery/14.jpg" alt="" loading="lazy" /></div>
    </div>

    <button id="gallery-scroll-right" class="nav-btn next-btn">❯</button>
  </section>

    <section class="contact-section" id="contact">
    <div class="card contact-card">
      <div class="contact-grid">
        <div id="social" class="social-container">
          <div class="section-title">
            Connect With Me
          </div>
          <p class="social-description">
            Feel free to reach out to me through the contact form on my portfolio or connect with me via email. I am always open to remote opportunities and collaborations.
          </p>

          <div class="social-links-wrapper">
            <a href="mailto:jaranilla.willy03@gmail.com" class="social-email-card" id="link-email">
              <div class="social-email-icon">
                <img src="icons/Google.svg" alt="Email">
              </div>
              <div class="social-email-info">
                <span class="social-email-label">EMAIL ADDRESS</span>
                <span class="social-email-text">jaranilla.willy03@gmail.com</span>
              </div>
            </a>

            <div class="social-icons-row">
              <a href="https://github.com/tradertres" target="_blank" class="social-icon-box" title="GitHub">
                <img src="icons/GitHub.svg" alt="GitHub">
              </a>
              <a href="https://www.linkedin.com/in/willy-jaranilla-435b20288" target="_blank" class="social-icon-box" title="LinkedIn">
                <img src="icons/LinkedIn.svg" alt="LinkedIn">
              </a>
              <a href="https://facebook.com/willyjaranilla3" target="_blank" class="social-icon-box" title="Facebook">
                <img src="icons/Facebook.svg" alt="Facebook">
              </a>
              <a href="https://instagram.com/tresthetrader" target="_blank" class="social-icon-box" title="Instagram">
                <img src="icons/Instagram.svg" alt="Instagram">
              </a>
              <a href="https://discord.com/tresthetrader" target="_blank" class="social-icon-box" title="Discord">
                <img src="icons/Discord.svg" alt="Discord">
              </a>
            </div>
          </div>
        </div>
      <div id="contact-form-section">
        <div class="section-title">
          Get In Touch
        </div>
        <form class="contact-form" id="contact-form">
          <div class="form-group">
            <input type="text" id="form-name" placeholder=" " required />
            <label for="form-name">Name</label>
          </div>
          <div class="form-group">
            <input type="email" id="form-email" placeholder=" " required />
            <label for="form-email">Email</label>
          </div>
          <div class="form-group full">
            <textarea id="form-message" placeholder=" " required></textarea>
            <label for="form-message">Message</label>
          </div>
          <div class="full form-submit-wrapper">
            <button type="submit" class="btn btn-primary btn-submit" id="btn-submit">
              Send Message
            </button>
          </div>
        </form>
      </div>
    </div>
    </div>
  </section>


   <footer class="footer" id="footer">
  <p>&copy; <?php echo date('Y'); ?> Willy Jaranilla. All rights reserved.</p>
</footer>

  <div class="gallery-modal" id="gallery-modal">
    <div class="gallery-modal-overlay" id="gallery-modal-close-bg"></div>
    
    <div class="gallery-modal-header">
      <div class="gallery-modal-counter" id="gallery-modal-counter"></div>
      <button class="gallery-modal-close" id="gallery-modal-close-btn">&times;</button>
    </div>

    <button class="modal-nav-btn prev-modal" id="gallery-modal-prev">&#10094;</button>
    
    <div class="gallery-modal-image-container">
      <img src="" id="gallery-modal-img" alt="Gallery View" />
    </div>
    
    <button class="modal-nav-btn next-modal" id="gallery-modal-next">&#10095;</button>

    <div class="gallery-modal-hint">Use arrow keys to navigate &bull; ESC to close</div>
  </div>

  <script>
document.addEventListener("DOMContentLoaded", () => {
  initThemeToggle();
  initScrollReveal();
  initContactForm();

  initGalleryScroll();
  initGalleryModal();
});

// Dark / Light Mode Toggle
function initThemeToggle() {
  const toggle = document.getElementById("theme-toggle");
  const body = document.body;
  let savedTheme = null;
  try {
    savedTheme = localStorage.getItem("theme");
  } catch (err) {
    console.warn("localStorage is disabled or not available in this environment.");
  }

  if (savedTheme === "dark") {
    body.classList.add("dark-mode");
  }

  toggle.addEventListener("click", () => {
    body.classList.toggle("dark-mode");
    const isDark = body.classList.contains("dark-mode");
    try {
      localStorage.setItem("theme", isDark ? "dark" : "light");
    } catch (err) {
    }
  });
}

function updateToggleIcon(isDark) {
  const thumb = document.querySelector(".toggle-thumb");
  thumb.textContent = isDark ? "🌙" : "☀️";
}

// Scroll Reveal (IntersectionObserver)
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

// Contact Form Submission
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

    // Form Validation
    if (!formData.name || !formData.email || !formData.message) {
      showToast("Please fill in all required fields.", "error");
      submitBtn.textContent = originalText;
      submitBtn.disabled = false;
      return;
    }

    try {
      const response = await fetch("process.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
        },
        body: JSON.stringify(formData),
      });

      const data = await response.json();

      if (data.success) {
        showToast(data.message, "success");
        form.reset();
      } else {
        showToast(data.error || "Failed to send message.", "error");
      }
    } catch (err) {
      console.error(err);
      showToast("An error occurred while sending the message.", "error");
    } finally {
      submitBtn.textContent = originalText;
      submitBtn.disabled = false;
    }
  });
}

// Toast Notification
function showToast(message, type = "success") {
  const existing = document.querySelector(".toast");
  if (existing) existing.remove();

  const toast = document.createElement("div");
  toast.className = `toast ${type}`;
  toast.textContent = message;
  document.body.appendChild(toast);

  // show display
  requestAnimationFrame(() => {
    toast.classList.add("show");
  });

  // Auto-hide after 4s
  setTimeout(() => {
    toast.classList.remove("show");
    setTimeout(() => toast.remove(), 400);
  }, 4000);
}

function escapeHtml(text) {
  const div = document.createElement("div");
  div.textContent = text;
  return div.innerHTML;
}

// Gallery Main Scroll Buttons
function initGalleryScroll() {
  const track = document.getElementById("gallery-track");
  const leftBtn = document.getElementById("gallery-scroll-left");
  const rightBtn = document.getElementById("gallery-scroll-right");

  if (!track || !leftBtn || !rightBtn) return;

  const updateGalleryScrollButtons = () => {
    // Left button
    if (track.scrollLeft <= 10) {
      leftBtn.classList.add("disabled");
    } else {
      leftBtn.classList.remove("disabled");
    }

    // Right button
    if (track.scrollLeft + track.clientWidth >= track.scrollWidth - 10) {
      rightBtn.classList.add("disabled");
    } else {
      rightBtn.classList.remove("disabled");
    }
  };

  leftBtn.addEventListener("click", () => {
    const item = track.querySelector(".gallery-item");
    const itemWidth = item ? item.offsetWidth + 14 : 234;
    track.scrollBy({ left: -(itemWidth + 20), behavior: "smooth" });
  });

  rightBtn.addEventListener("click", () => {
    const item = track.querySelector(".gallery-item");
    const itemWidth = item ? item.offsetWidth + 14 : 234;
    track.scrollBy({ left: itemWidth + 20, behavior: "smooth" });
  });

  track.addEventListener("scroll", updateGalleryScrollButtons);
  window.addEventListener("resize", updateGalleryScrollButtons);

  updateGalleryScrollButtons();
}

// Gallery Modal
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
      prevBtn.style.display = index === 0 ? "none" : "flex";
    }
    if (nextBtn) {
      nextBtn.style.display = index === galleryItems.length - 1 ? "none" : "flex";
    }
  };

  galleryItems.forEach((img, index) => {
    img.style.cursor = "pointer";

    img.addEventListener("click", () => {
      currentIndex = index;
      updateModalContent(currentIndex);
      modal.classList.add("active");
      document.body.style.overflow = "hidden";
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
    document.body.style.overflow = "";
  };

  closeBtn.addEventListener("click", closeModal);
  overlay.addEventListener("click", closeModal);

  // Keyboard navigation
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
</script>
  
</body>
</html>