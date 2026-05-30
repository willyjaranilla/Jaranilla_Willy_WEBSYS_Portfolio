<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Willy Jaranilla | Web Portfolio</title>
  <link rel="icon" type="image/png" href="profile/profilepic.png" />
  <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>

<body>
  <div class="page-grid">
    <div class="card header-card full-width" id="header">
      <img src="profile/profilepic.png" alt="Willy Jaranilla" class="profile-img stagger-item stagger-1" />
      <div class="header-info">
        <div class="header-title-wrapper stagger-item stagger-2">
          <h1 class="header-title">Willy L. Jaranilla III</h1>
          <svg aria-label="Verified" fill="#1d9bf0" height="30" role="img" viewBox="0 0 40 40" width="30">
            <path
              d="M20.396 11c-.018-.646-.215-1.275-.57-1.816-.354-.54-.852-.972-1.438-1.246.223-.607.27-1.264.14-1.897-.131-.634-.437-1.218-.882-1.687-.47-.445-1.053-.75-1.687-.882-.633-.13-1.29-.083-1.897.14-.273-.587-.704-1.086-1.245-1.44S11.647 1.62 11 1.604c-.646.017-1.273.213-1.813.568s-.969.854-1.24 1.44c-.608-.223-1.267-.272-1.902-.14-.635.13-1.22.436-1.69.882-.445.47-.749 1.055-.878 1.688-.13.633-.08 1.29.144 1.896-.587.274-1.087.705-1.443 1.245-.356.54-.555 1.17-.574 1.817.02.647.218 1.276.574 1.817.356.54.856.972 1.443 1.245-.224.606-.274 1.263-.144 1.896.13.634.433 1.218.877 1.688.47.443 1.054.747 1.687.878.633.132 1.29.084 1.897-.136.274.586.705 1.084 1.246 1.439.54.354 1.17.551 1.816.569.647-.016 1.276-.213 1.817-.567s.972-.854 1.245-1.44c.604.239 1.266.296 1.903.164.636-.132 1.22-.447 1.68-.907.46-.46.776-1.044.908-1.681s.075-1.299-.165-1.903c.586-.274 1.084-.705 1.439-1.246.354-.54.551-1.17.569-1.816zM9.662 14.85l-3.429-3.428 1.293-1.302 2.072 2.072 4.4-4.794 1.347 1.246z">
            </path>
          </svg>
        </div>
        <div class="location stagger-item stagger-3">
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
            stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
            <circle cx="12" cy="10" r="3" />
          </svg>
          Caloocan, Philippines
        </div>
        <div class="job-title stagger-item stagger-4">BSIT Student \ Full-Stack Developer</div>
        <div class="header-actions stagger-item stagger-5">
          <a href="pdf/JARANILLA CV.pdf?v=<?= filemtime('pdf/JARANILLA CV.pdf') ?>" target="_blank"
            class="btn btn-primary" id="btn-resume">
            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
              <polyline points="7 10 12 15 17 10"></polyline>
              <line x1="12" y1="15" x2="12" y2="3"></line>
            </svg>
            View Resume
          </a>
          <a href="#contact" class="btn btn-secondary" id="btn-email">
            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <line x1="22" y1="2" x2="11" y2="13"></line>
              <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
            </svg>
            Send Email
          </a>
        </div>
      </div>
      <button class="theme-toggle" id="theme-toggle" aria-label="Toggle dark mode">
        <span class="toggle-thumb">
          <svg class="sun-icon" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="5"></circle>
            <line x1="12" y1="1" x2="12" y2="3"></line>
            <line x1="12" y1="21" x2="12" y2="23"></line>
            <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
            <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
            <line x1="1" y1="12" x2="3" y2="12"></line>
            <line x1="21" y1="12" x2="23" y2="12"></line>
            <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
            <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
          </svg>
          <svg class="moon-icon" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
          </svg>
        </span>
      </button>
    </div>

    <div class="card" id="about">
      <div class="section-title">
        About
      </div>
      <p class="stagger-item stagger-1">I am a third-year Bachelor of Science in Information Technology student at STI
        College Fairview with a strong
        interest in creating digital solutions that are simple, efficient, and user-friendly. I enjoy turning business
        ideas into clean and functional systems that solve real-world problems.</p>
      <p class="stagger-item stagger-2">As a hard of hearing person, I have developed a strong attention to detail and a
        visual way of thinking. This
        helps me create organized, readable code, and design interfaces that are clear and easy to use. I value clear
        communication and thoughtful design when building software.</p>
      <p class="stagger-item stagger-3">My goal is to continue improving my skills in web development and build a remote
        career where I can work with
        people from different parts of the world. I am passionate about technology and excited to keep learning and
        growing in the field.</p>
    </div>

    <div class="card" id="experience">
      <div class="section-title">
        Experience
      </div>

      <div class="timeline-container">
        <div class="timeline-item active stagger-item stagger-1">
          <div class="timeline-marker"></div>
          <div class="timeline-content">
            <div class="timeline-role">BS Information Technology</div>
            <div class="timeline-company">STI College Fairview</div>
          </div>
          <div class="timeline-year">2023-Present</div>
        </div>

        <div class="timeline-item stagger-item stagger-2">
          <div class="timeline-marker"></div>
          <div class="timeline-content">
            <div class="timeline-role">Capstone 1</div>
            <div class="timeline-company">Online Ordering with Inventory Management System for Motolectron - North
              Caloocan</div>
          </div>
          <div class="timeline-year">2026</div>
        </div>

        <div class="timeline-item stagger-item stagger-3">
          <div class="timeline-marker"></div>
          <div class="timeline-content">
            <div class="timeline-role">Mini Capstone</div>
            <div class="timeline-company">Computerized Sales and Inventory System for 4Sisters Store</div>
          </div>
          <div class="timeline-year">2025</div>
        </div>

        <div class="timeline-item stagger-item stagger-4">
          <div class="timeline-marker"></div>
          <div class="timeline-content">
            <div class="timeline-role">Technopreneurship</div>
            <div class="timeline-company">BrowsiBuy</div>
          </div>
          <div class="timeline-year">2025</div>
        </div>

        <div class="timeline-item stagger-item stagger-5">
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
      <div class="section-header-flex">
        <div class="section-title">Tech Stack</div>
        <button class="view-all-btn" id="view-all-tech">View All
          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="m9 18 6-6-6-6" />
          </svg>
        </button>
      </div>
      <div id="techstack-container">
        <div class="techstack-category stagger-item stagger-1">
          <h3>Frontend</h3>
          <div class="techstack-pills">
            <span class="pill frontend"><img src="icons/HTML5.svg" alt="HTML5">HTML5</span>
            <span class="pill frontend"><img src="icons/CSS3.svg" alt="CSS3">CSS3</span>
            <span class="pill frontend"><img src="icons/JavaScript.svg" alt="JavaScript">JavaScript</span>
            <span class="pill frontend"><img src="icons/TypeScript.svg" alt="TypeScript">TypeScript</span>
            <span class="pill frontend"><img src="icons/React.svg" alt="React">React</span>
            <span class="pill frontend"><img src="icons/Next.js.svg" alt="Next.js">Next.js</span>
            <span class="pill frontend"><img src="icons/Tailwind CSS.svg" alt="Tailwind CSS">Tailwind CSS</span>
            <span class="pill frontend"><img src="icons/Bootstrap.svg" alt="Bootstrap">Bootstrap</span>
            <span class="pill frontend"><img src="icons/Vite.js.svg" alt="Vite.js">Vite.js</span>
          </div>
        </div>
        <div class="techstack-category stagger-item stagger-2">
          <h3>Backend</h3>
          <div class="techstack-pills">
            <span class="pill backend"><img src="icons/Csharp.svg" alt="C#">C#</span>
            <span class="pill backend"><img src="icons/NET core.svg" alt=".NET Core">.NET Core</span>
            <span class="pill backend"><img src="icons/PHP.svg" alt="PHP">PHP</span>
            <span class="pill backend"><img src="icons/Python.svg" alt="Python">Python</span>
            <span class="pill backend"><img src="icons/Node.js.svg" alt="Node.js">Node.js</span>
            <span class="pill backend"><img src="icons/Java.svg" alt="Java">Java</span>
            <span class="pill backend"><img src="icons/Supabase.svg" alt="Supabase">Supabase</span>
            <span class="pill backend"><img src="icons/Prisma.svg" alt="Prisma">Prisma</span>
          </div>
        </div>
        <div class="techstack-category stagger-item stagger-3">
          <h3>Database</h3>
          <div class="techstack-pills">
            <span class="pill database"><img src="icons/SQL Server.svg" alt="SQL Server">SQL Server</span>
            <span class="pill database"><img src="icons/MongoDB.svg" alt="MongoDB">MongoDB</span>
            <span class="pill database"><img src="icons/PostgreSQL.svg" alt="PostgreSQL">PostgreSQL</span>
          </div>
        </div>
        <div class="techstack-category stagger-item stagger-4">
          <h3>DevOps</h3>
          <div class="techstack-pills">
            <span class="pill tools"><img src="icons/Git.svg" alt="Git">Git</span>
            <span class="pill tools"><img src="icons/GitHub.svg" alt="GitHub">GitHub</span>
            <span class="pill tools"><img src="icons/Visual Studio Code.svg" alt="VS Code">VS Code</span>
            <span class="pill tools"><img src="icons/Visual Studio.svg" alt="Visual Studio">Visual Studio</span>
            <span class="pill tools"><img src="icons/Discord.svg" alt="Discord">Discord</span>
            <span class="pill tools"><img src="icons/Linux.svg" alt="Linux">Linux</span>
            <span class="pill tools"><img src="icons/Antigravity.svg" alt="Antigravity IDE">Antigravity IDE</span>
          </div>
        </div>
      </div>
    </div>

    <div class="card" id="nontechstack">
      <div class="section-title">
        Skills
      </div>
      <div id="nontechstack-container">
        <div class="skills-bento">
          <div class="skill-card bento-large stagger-item stagger-1">
            <div class="skill-name">Problem Solving</div>
            <p class="skill-desc">I break down complex issues into manageable parts and methodically apply technical
              troubleshooting to find efficient lasting solutions</p>
          </div>
          <div class="skill-card stagger-item stagger-2">
            <div class="skill-name">Teamwork</div>
          </div>
          <div class="skill-card stagger-item stagger-3">
            <div class="skill-name">Adaptability</div>
          </div>
          <div class="skill-card stagger-item stagger-4">
            <div class="skill-name">Communication</div>
          </div>
          <div class="skill-card stagger-item stagger-5">
            <div class="skill-name">Time Management</div>
          </div>
          <div class="skill-card stagger-item stagger-6">
            <div class="skill-name">Analytical Thinking</div>
          </div>
        </div>
      </div>
    </div>

    <div class="card full-width" id="achievements">
      <div class="section-title">
        Achievements
      </div>
      <ul class="achievements-list">
        <li class="stagger-item stagger-1">
          <div class="timeline-content">
            <div class="timeline-role">Champion in Codefest</div>
            <div class="timeline-company">STI Fairview Tagisan ng Talino</div>
          </div>
          <div class="timeline-year">2026</div>
        </li>
        <li class="stagger-item stagger-2">
          <div class="timeline-content">
            <div class="timeline-role">Advanced Database Expert</div>
            <div class="timeline-company">Advanced Database Systems</div>
          </div>
          <div class="timeline-year">2025</div>
        </li>
        <li class="stagger-item stagger-3">
          <div class="timeline-content">
            <div class="timeline-role">Java Fundamentals</div>
            <div class="timeline-company">Computer Programming 2</div>
          </div>
          <div class="timeline-year">2024</div>
        </li>
      </ul>
    </div>
  </div>

  <section class="projects-section" id="projects">
    <div class="section-header-flex">
      <h2 class="section-title">Projects</h2>
      <button class="view-all-btn" id="view-all-projects">
        View All
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"
          stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="m9 18 6-6-6-6" />
        </svg>
      </button>
    </div>
    <div class="projects-grid" id="projects-grid">
      <div class="project-card">
        <div class="project-img-wrapper">
          <img src="projects/aurawj.png" alt="AURA WJ" class="project-img" loading="lazy" />
        </div>
        <div class="project-body">
          <h3 class="project-title">AURA WJ</h3>
          <p class="project-desc">Interactive 3D digital ecosystem</p>
          <div class="project-tags">
            <span class="project-tag"><img src="icons/TypeScript.svg" alt="Typescript">Typescript</span>
            <span class="project-tag"><img src="icons/React.svg" alt="React">React</span>
            <span class="project-tag"><img src="icons/Next.js.svg" alt="Next.js">Next.js</span>
            <span class="project-tag"><img src="icons/Tailwind CSS.svg" alt="Tailwind CSS">Tailwind CSS</span>
            <span class="project-tag"><img src="icons/Supabase.svg" alt="Supabase">Supabase</span>
          </div>
          <div class="project-links">
            <a href="https://github.com/TraderTres/auraWJ" target="_blank" rel="noopener noreferrer">
              <img src="icons/GitHub.svg" alt="GitHub" width="18" height="18">
              Repository
            </a>
          </div>
        </div>
      </div>

      <div class="project-card">
        <div class="project-img-wrapper">
          <img src="projects/kape.png" alt="Kape" class="project-img" loading="lazy" />
        </div>
        <div class="project-body">
          <h3 class="project-title">Kape</h3>
          <p class="project-desc">Local coffee e-commerce platform</p>
          <div class="project-tags">
            <span class="project-tag"><img src="icons/TypeScript.svg" alt="Typescript">Typescript</span>
            <span class="project-tag"><img src="icons/Tailwind CSS.svg" alt="Tailwind CSS">Tailwind CSS</span>
            <span class="project-tag"><img src="icons/Next.js.svg" alt="Next.js">Next.js</span>
            <span class="project-tag"><img src="icons/PostgreSQL.svg" alt="PostgreSQL">PostgreSQL</span>
            <span class="project-tag"><img src="icons/Supabase.svg" alt="Supabase">Supabase</span>
            <span class="project-tag"><img src="icons/Prisma.svg" alt="Prisma">Prisma</span>
          </div>
          <div class="project-links">
            <a href="https://github.com/TraderTres/Kape" target="_blank" rel="noopener noreferrer">
              <img src="icons/GitHub.svg" alt="GitHub" width="18" height="18">
              Repository
            </a>
          </div>
        </div>
      </div>

      <div class="project-card">
        <div class="project-img-wrapper">
          <img src="projects/nexuslms.png" alt="NexusLMS" class="project-img" loading="lazy" />
        </div>
        <div class="project-body">
          <h3 class="project-title">NexusLMS</h3>
          <p class="project-desc">Integrated academic management platform</p>
          <div class="project-tags">
            <span class="project-tag"><img src="icons/TypeScript.svg" alt="Typescript">Typescript</span>
            <span class="project-tag"><img src="icons/React.svg" alt="React">React</span>
            <span class="project-tag"><img src="icons/Tailwind CSS.svg" alt="Tailwind CSS">Tailwind CSS</span>
            <span class="project-tag"><img src="icons/Node.js.svg" alt="Node.js">Node.js</span>
            <span class="project-tag"><img src="icons/Supabase.svg" alt="Supabase">Supabase</span>
            <span class="project-tag"><img src="icons/PostgreSQL.svg" alt="PostgreSQL">PostgreSQL</span>
          </div>
          <div class="project-links">
            <a href="https://github.com/TraderTres/enrollmentsystem" target="_blank" rel="noopener noreferrer">
              <img src="icons/GitHub.svg" alt="GitHub" width="18" height="18">
              Repository
            </a>
          </div>
        </div>
      </div>

      <div class="project-card">
        <div class="project-img-wrapper">
          <img src="projects/fitlog.png" alt="FitLog" class="project-img" loading="lazy" />
        </div>
        <div class="project-body">
          <h3 class="project-title">FitLog</h3>
          <p class="project-desc">Full-stack fitness and sports tracker</p>
          <div class="project-tags">
            <span class="project-tag"><img src="icons/TypeScript.svg" alt="Typescript">Typescript</span>
            <span class="project-tag"><img src="icons/React.svg" alt="React">React</span>
            <span class="project-tag"><img src="icons/Node.js.svg" alt="Node.js">Node.js</span>
            <span class="project-tag"><img src="icons/Supabase.svg" alt="Supabase">Supabase</span>
          </div>
          <div class="project-links">
            <a href="https://github.com/TraderTres/Fitness-Sports-Logger" target="_blank" rel="noopener noreferrer">
              <img src="icons/GitHub.svg" alt="GitHub" width="18" height="18">
              Repository
            </a>
          </div>
        </div>
      </div>

      <div class="project-card">
        <div class="project-img-wrapper">
          <img src="projects/tresifyshop.png" alt="TresifyShop" class="project-img" loading="lazy" />
        </div>
        <div class="project-body">
          <h3 class="project-title">TresifyShop</h3>
          <p class="project-desc">Custom online retail platform</p>
          <div class="project-tags">
            <span class="project-tag"><img src="icons/HTML5.svg" alt="HTML">HTML5</span>
            <span class="project-tag"><img src="icons/CSS3.svg" alt="CSS">CSS3</span>
            <span class="project-tag"><img src="icons/JavaScript.svg" alt="Javascript">JavaScript</span>
          </div>
          <div class="project-links">
            <a href="https://github.com/TraderTres/TresifyShop" target="_blank" rel="noopener noreferrer">
              <img src="icons/GitHub.svg" alt="GitHub" width="18" height="18">
              Repository
            </a>
          </div>
        </div>
      </div>

      <div class="project-card">
        <div class="project-img-wrapper">
          <img src="projects/stiadvertisementsurvey.png" alt="STI Advertisement Survey" class="project-img"
            loading="lazy" />
        </div>
        <div class="project-body">
          <h3 class="project-title">STI Advertisement Survey</h3>
          <p class="project-desc">Interactive data collection interface</p>
          <div class="project-tags">
            <span class="project-tag"><img src="icons/HTML5.svg" alt="HTML">HTML5</span>
            <span class="project-tag"><img src="icons/CSS3.svg" alt="CSS">CSS3</span>
          </div>
          <div class="project-links">
            <a href="https://github.com/TraderTres/STIAdvertisementSurveyForm" target="_blank"
              rel="noopener noreferrer">
              <img src="icons/GitHub.svg" alt="GitHub" width="18" height="18">
              Repository
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="reflection-section" id="reflection">
    <div class="section-title">Reflection</div>
    <div class="editorial-layout">
      <div class="editorial-quote-container stagger-item stagger-1">
        <h2 class="editorial-quote">
          Learning about Web Systems has been like discovering a superpower.
        </h2>
      </div>
      <div class="editorial-content word-animate">
        <p class="reflection-text">
          Before I started this subject, I only knew how to look at websites. I would click on buttons, watch videos, or
          look at online websites but I never knew how any of it actually worked. Now, I know the secret behind the
          screen.
        </p>
        <p class="reflection-text">
          In Web Systems and Technologies, I learned that building a website is like playing with digital building
          blocks. We use different computer languages to make everything come to life. First, there is
          <strong>HTML</strong> which acts like the skeleton or the frame of a house. It holds all the words, boxes, and
          pictures together. Then, we use <strong>CSS</strong>. If <strong>HTML</strong> is the skeleton,
          <strong>CSS</strong> is the paint and decorations. It makes everything look beautiful with dark colors,
          glowing effects, and neat designs.
        </p>
        <p class="reflection-text">
          Finally, there are languages like <strong>JavaScript</strong> and <strong>PHP</strong>. These are the brain
          and memory of the website. They are the reason why clicking a button actually does something like adding an
          item to a shopping cart or saving a user's information.
        </p>
        <p class="reflection-text">
          The most exciting part of this class was building real things. Instead of just reading books, I created my own
          working systems from scratch. I made an online ordering system where people could browse items, and a place to
          track inventory. It felt like magic. I would type special words and symbols, and suddenly a real working
          website would appear.
        </p>
        <p class="reflection-text">
          Of course, it was not always easy. Sometimes, my website would break because I forgot a tiny symbol or
          misspelled one word. I had to act like a detective searching through lines of code to find that mistake. It
          taught me patience. Every time I solved the puzzle, I felt really proud. This class changed how I see the
          internet. I am now ready to build the future.
        </p>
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
      <div class="gallery-item"><img src="gallery/15.jpg" alt="" loading="lazy" /></div>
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
            Feel free to reach out to me through the contact form on my portfolio or connect with me via email. I am
            always open to remote opportunities and collaborations.
          </p>

          <div class="social-links-wrapper">
            <a href="mailto:jaranilla.willy03@gmail.com" class="social-email-card" id="link-email">
              <div class="social-email-icon">
                <img src="icons/Google Mail.svg" alt="Email">
              </div>
              <div class="social-email-info">
                <span class="social-email-label">Email Address</span>
                <span class="social-email-text">jaranilla.willy03@gmail.com</span>
              </div>
            </a>

            <div class="social-icons-row">
              <a href="https://github.com/tradertres" target="_blank" class="social-icon-box" title="GitHub">
                <img src="icons/GitHub.svg" alt="GitHub">
              </a>
              <a href="https://www.linkedin.com/in/willy-jaranilla-435b20288" target="_blank" class="social-icon-box"
                title="LinkedIn">
                <img src="icons/LinkedIn.svg" alt="LinkedIn">
              </a>
              <a href="https://facebook.com/willyjaranilla3" target="_blank" class="social-icon-box" title="Facebook">
                <img src="icons/Facebook.svg" alt="Facebook">
              </a>
              <a href="https://instagram.com/tresthetrader" target="_blank" class="social-icon-box" title="Instagram">
                <img src="icons/Instagram.svg" alt="Instagram">
              </a>
              <a href="https://discordapp.com/users/tresthetrader" target="_blank" class="social-icon-box"
                title="Discord">
                <img src="icons/Discord.svg" alt="Discord">
              </a>
            </div>
          </div>
        </div>
        <div id="contact-form-section">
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
                Get in touch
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

  <div class="techstack-modal" id="techstack-modal">
    <div class="techstack-modal-content">
      <div class="techstack-modal-topbar">
        <button class="techstack-modal-back" id="techstack-modal-close">
          <img src="icons/ArrowLeftSide.svg" alt="Back">
          Back to Home
        </button>
        <div class="techstack-modal-title">Tech Stack</div>
      </div>
      <div id="techstack-modal-body">
      </div>
    </div>
    <footer class="footer">
      <p>&copy; <?php echo date('Y'); ?> Willy Jaranilla. All rights reserved.</p>
    </footer>
  </div>

  <div class="techstack-modal" id="projects-modal">
    <div class="techstack-modal-content">
      <div class="techstack-modal-topbar">
        <button class="techstack-modal-back" id="projects-modal-close">
          <img src="icons/ArrowLeftSide.svg" alt="Back">
          Back to Home
        </button>
        <div class="techstack-modal-title">All Projects</div>
      </div>
      <div id="projects-modal-body">
      </div>
    </div>
    <footer class="footer">
      <p>&copy;
        <?php echo date('Y'); ?> Willy Jaranilla. All rights reserved.
      </p>
    </footer>
  </div>

  <div class="project-preview-modal" id="project-preview-modal">
    <div class="project-preview-overlay" id="project-preview-overlay"></div>
    <div class="project-preview-header">
      <div class="project-preview-close" id="project-preview-close">&times;</div>
    </div>
    <div class="project-preview-image-container">
      <img src="" alt="Preview" id="project-preview-img" />
    </div>
  </div>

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
  </script>
  <script src="script.js?v=<?php echo time(); ?>"></script>
</body>

</html>