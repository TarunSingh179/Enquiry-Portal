# Admission Enquiry Portal - RITE India 🎓

A modern, highly interactive, frontend-only admission enquiry portal designed for Radhakrishna Institute of Technology and Engineering (RITE). It provides a visually stunning user experience and captures admission leads by seamlessly redirecting students directly to a designated WhatsApp numbers with pre-filled enquiry data.

## 🚀 Features

- **Frontend-Only Architecture:** Eliminates the need for a backend database or server processing. All routing is handled strictly on the client.
- **WhatsApp Integration:** The core functionality (`submitBtn`) captures form inputs (Name, Phone, Course, Message) and redirects the user to the institute's WhatsApp chat (`wa.me`) using encoded message formatting.
- **Advanced UI Animations:**
  - Dynamic **Particle System** background (`particles`).
  - **Animated Stat Counters** that count up natively on scroll intersection.
  - **Parallax Geometric Shapes** responding to mouse movements on desktop.
  - Staggered CSS fade-in animations for form fields and ripple effects on inputs.
- **Responsive Design:** Includes specialized logic scaling particle counts and adjusting flex layouts dynamically between mobile (<600px) and desktop (>900px).
- **Custom Modals:** Features a sleek success modal intercepting the click before opening the WhatsApp new tab.

## 💻 Tech Stack

- **Frontend Core:** HTML5, Modern CSS3 with Variables
- **Interactivity:** Vanilla JavaScript (`script.js`) 
- **Icons & Typography:** Font Awesome 6.x, Google Fonts (Inter)

## 📁 Source Configuration

- `index.php`: The main entry file acting as a static HTML page containing the form and layout structure. (Note: Originally PHP, but currently contains pure HTML).
- `style.css`: Contains keyframe animations, responsive media queries, and root CSS variables for brand coloring.
- `script.js`: Houses the logic for Intersection Observers, DOM manipulation, Parallax mathematics, and WhatsApp string formatting.
- `process.php`: Deprecated file previously used for backend submissions.

## 🛠️ Usage

Since there is no server-side dependency, you can simply open `index.php` (or rename it to `index.html`) in any modern web browser to view and use the application locally.
