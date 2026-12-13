<?php
session_start();
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Portfolio Website Main Page</title>
    <!-- Reset Styles -->
    <link rel="stylesheet" href="./css/reset.css" />
    <!-- Main Styles -->
    <link rel="stylesheet" href="./css/index_stylesheet.css" />
    <link
      rel="stylesheet"
      href="./css/index_mobile_stylesheet.css"
      media="screen and (max-width: 768px )"
    />
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
      rel="stylesheet"
    />
  </head>
  <body>
    <!-- Navigation Bar -->
    <nav class="navigation-bar">
      <ul class="navigation-list">
        <li><a href="./index.php">Homepage</a></li>
        <li><a href="./viewBlog.php">Blog</a></li>
        <li><a href="./skills.php">Skills</a></li>
        <li><a href="./education.php">Education</a></li>
        <li><a href="./portfolio.php">Portfolio</a></li>
        <?php
        if (isset($_SESSION['logged_in'])) {
            echo '<li><a href="./logout.php">Logout</a></li>';
        } else {
            echo '<li><a href="./login.php">Login</a></li>';
        }
        ?>
      </ul>
    </nav>

    <!-- Hero Section -->
    <header class="hero">
      <div class="hero-content">
        <h1>Rao Moeen Khan</h1>
        <?php
        if (isset($_SESSION['logged_in'])) {
            echo "<p>Welcome Admin!</p>";
        } else {
            echo "<p>Welcome Visitor!</p>";
        }
        ?>
        <p>Software Developer | Designer | Creator</p>
      </div>
    </header>

    <!-- About Me Section -->
    <section id="about-me">
      <div class="about-me-text">
        <h2 class="About-Me-Title">About Me</h2>

        <p>
          I am a Computer Science and Artificial Intelligence student at Queen
          Mary University of London (QMUL) with a strong passion for technology,
          software development, and problem-solving. My academic studies have
          allowed me to develop a solid foundation in programming, algorithms,
          and intelligent systems, while also encouraging me to explore
          different areas of computer science through practical projects and
          independent learning.
        </p>

        <p>
          I have experience working with several programming languages and
          technologies, including Java (Object-Oriented Programming), Python,
          HTML, CSS, and JavaScript. Through my studies and personal projects, I
          have gained a strong understanding of object-oriented design
          principles, data structures, and software development practices. I
          particularly enjoy designing and building web applications that are
          both functional and visually appealing.
        </p>
        <br /><!-- <br /> Remove this later -->
        <p>
          My main interests lie in full-stack web development, where I enjoy
          working on both the front-end and back-end aspects of applications. On
          the front-end side, I focus on creating responsive, user-friendly
          interfaces using HTML, CSS, and JavaScript, while ensuring clean
          design and good user experience. On the back-end side, I enjoy working
          with logic, data handling, and application structure to build reliable
          systems that support dynamic web functionality.
        </p>
        <br />
        <p>
          In addition to traditional development, I also have experience using
          Elementor, which has given me practical exposure to website design,
          layout structuring, and content management. This experience has helped
          me better understand how design tools and development workflows can be
          combined to build professional and visually engaging websites.
        </p>
        <br />
        <p>
          Alongside web development, I am also highly interested in machine
          learning and artificial intelligence. I enjoy exploring how
          intelligent algorithms and data-driven models can be used to solve
          real-world problems and improve decision-making systems. As I continue
          my studies, I aim to deepen my knowledge in areas such as machine
          learning, data analysis, and intelligent system design.
        </p>
        <br />
        <p>
          I am always motivated to learn new technologies, experiment with new
          tools, and improve my development skills through hands-on projects and
          collaboration. My goal is to continue growing as a developer while
          building innovative solutions that combine modern software development
          with intelligent technologies.
        </p>
      </div>
      <figure class="me">
        <img src="./images/me longer.jpg" alt="" />
        <figcaption>A Photo of Me!</figcaption>
      </figure>
    </section>

    <section class="skills-education-row">
      <aside class="skills-achievements-section">
        <h2>Skills & Achievements</h2>
        <div class="skills-achievements-container">
          <div class="skills">
            <h3>Skills</h3>
            <ul>
              <li>Proficient in Java, Python, HTML, CSS, and JavaScript</li>
              <li>Eager to learn about web development frameworks and tools</li>
              <li>
                Strong understanding of object-oriented programming principles
              </li>
              <li>
                Familiarity with machine learning concepts and AI Automation
              </li>
              <li>Good problem-solving and analytical skills</li>
              <li>Worked with Elementor & WordPress</li>
            </ul>
          </div>

          <div class="achievements">
            <h3>Achievements</h3>
            <ul>
              <li>
                Completed multiple web development projects using modern
                technologies
              </li>
              <li>Contributed to open-source projects on GitHub</li>
              <li>
                Received positive feedback for design and functionality of
                personal projects
              </li>
              <li>Participated in coding competitions and hackathons</li>
            </ul>
          </div>
        </div>
      </aside>

      <aside class="education-section">
        <h2>Education</h2>
        <div class="education-container">
          <h3>Queen Mary University of London (QMUL)</h3>
          <p>
            Bachelor of Science in Computer Science and Artificial Intelligence
            (Expected Graduation: 2029)
          </p>
          <ul>
            <li>
              Relevant Coursework: Data Structures, Algorithms, Machine
              Learning, Web Development
            </li>
            <li>
              Projects: Developed a full-stack web application for managing my
              portfolio; Developed a 2 player cat and mouse game in Java.
            </li>
            <li>
              Extracurricular Activities: Member of the Computer Science
              Society; Participated in hackathons outside University.
            </li>
          </ul>
        </div>

        <div class="education-container">
          <h3>Barking Abbey School</h3>
          <p>GCSEs & A Levels</p>
          <ul>
            <li>
              <strong>A Levels:</strong> A* in Maths, A in Physics, A in
              Business
            </li>
            <li>
              Appointed School Ambassador during sixth form, representing the
              school at events and to prospective students and parents
            </li>
          </ul>
        </div>
      </aside>
    </section>

    <h2 class="testimonials__title">Testimonials</h2>
    <section class="testimonials">
      <div class="card card--bg-purple card--Babrul">
        <header class="card__header">
          <div>
            <h3>Babrul Matin</h3>
            <p>CEO Properteers Group</p>
          </div>
        </header>
        <p class="card__lead">
          My website came out better than I expected — a pleasure to work with
        </p>
        <p class="card__quote">
          "I was an EMT for many years before I joined the bootcamp. I've been
          looking to make a transition and have heard some people who had an
          amazing experience here. I signed up for the free intro course and
          found it incredibly fun! I enrolled shortly thereafter. The next 12
          weeks was the best - and most grueling - time of my life. Since
          completing the course, I've successfully switched careers, working as
          a Software Engineer at a VR startup."
        </p>
      </div>

      <div class="card card--bg-gray-blue card--RaoKhan">
        <header class="card__header">
          <div>
            <h3>Manzoor Khan</h3>
            <p>Managing Director - Morgan Hill Solicitors</p>
          </div>
        </header>
        <p class="card__lead">
          The team was very productive, finished project in two weeks
        </p>
        <p class="card__quote">
          Absolutely thrilled with my new website! Clean, professional, and easy
          for me to manage myself thanks to Elementor. Couldn't have asked for
          better — highly recommend"
        </p>
      </div>

      <div class="card card--NaeemKhan">
        <header class="card__header">
          <div>
            <h3>Naeem Khan</h3>
            <p>Lawyer</p>
          </div>
        </header>
        <p class="card__lead">An overall wonderful and rewarding experience</p>
        <p class="card__quote">
          The client registration system built on GoHighLevel has been a game
          changer for my business. Everything is automated and runs smoothly,
          saving me hours every week. Professional, communicative, and delivered
          exactly what I needed. Highly recommend!
        </p>
      </div>

      <div class="card card--bg-black-blue card--FaisalHussain">
        <header class="card__header">
          <div>
            <h3>Faisal Hussain</h3>
            <p>Student in Economics & Maths</p>
          </div>
        </header>
        <p class="card__lead">
          Best Python tutor I've come across. Explains everything clearly.
        </p>
        <p class="card__quote">
          Before these lessons I struggled to even understand the basics of
          Python and felt completely lost. The teaching style made everything so
          much easier to grasp — complex concepts were broken down in a way that
          actually made sense. Now I'm building my own projects with confidence
          and genuinely enjoying coding. A fantastic teacher who clearly knows
          their stuff and truly cares about your progress. Would recommend to
          anyone looking to learn Python, whether you're a complete beginner or
          looking to level up.
        </p>
      </div>

      <div class="card card--AliShafi">
        <header class="card__header">
          <div>
            <h3>Ali Shafi</h3>
            <p>Tanker Operator</p>
          </div>
        </header>
        <p class="card__lead">
          Professional, easy going, and an absolute pleasure to work with
        </p>
        <p class="card__quote">
          "I've worked with a lot of people in this industry but rarely come
          across someone who balances professionalism and a relaxed,
          approachable manner so well. Nothing was ever too much trouble,
          communication was always on point, and the final result exceeded my
          expectations. Genuinely one of the easiest and most enjoyable working
          experiences I've had. Highly recommend without hesitation!"
        </p>
      </div>
    </section>
    <!-- Contact Section -->
    <section id="contact">
      <h2 class="contact__title">Contact Me</h2>
      <div class="contact__inner">
        <div class="contact__info">
          <h3>Get In Touch</h3>
          <p>
            Feel free to reach out — whether it's a project, collaboration, or
            just a chat.
          </p>
          <div class="contact__email">
            <span class="contact__label">Email</span>
            <a href="mailto:raokhan.dev@outlook.com">raokhan.dev@outlook.com</a>
          </div>
          <div class="contact__email">
            <span class="contact__label">Location</span>
            <span>London, United Kingdom</span>
          </div>
        </div>

        <form class="contact__form" action="#" method="POST">
          <div class="form__group">
            <label for="name">Name</label>
            <input
              type="text"
              id="name"
              name="name"
              placeholder="Your name"
              required
            />
          </div>
          <div class="form__group">
            <label for="email">Email</label>
            <input
              type="email"
              id="email"
              name="email"
              placeholder="your@email.com"
              required
            />
          </div>
          <div class="form__group">
            <label for="subject">Subject</label>
            <input
              type="text"
              id="subject"
              name="subject"
              placeholder="Subject"
            />
          </div>
          <div class="form__group">
            <label for="message">Message</label>
            <textarea
              id="message"
              name="message"
              rows="5"
              placeholder="Your message..."
              required
            ></textarea>
          </div>
          <button type="submit" class="form__submit">Send Message</button>
        </form>
      </div>
    </section>

    <footer>
      <p>Rao Moeen Khan</p>
      <ul class="footer-social-links">
        <li>
          <a
            href="https://github.com/raokhandev"
            target="_blank"
            rel="noopener noreferrer"
            >GitHub</a
          >
        </li>
        <li>
          <a
            href="https://www.instagram.com/raomoeen_khan/"
            target="_blank"
            rel="noopener noreferrer"
            >Instagram</a
          >
        </li>
        <li>
          <a
            href="https://uk.linkedin.com/in/rao-moeen-khan-6a0b04276"
            target="_blank"
            rel="noopener noreferrer"
            >LinkedIn</a
          >
        </li>
      </ul>
    </footer>
  </body>
</html>
