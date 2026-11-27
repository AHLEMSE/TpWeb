# International Cooperation Project Tracking Module

Project developed as part of the TpWEB course at Higher School of Computer Science ESI
Author: Sellami Ahlem

## Context

This project consists of developing a web module for tracking a university's international cooperation projects.

**Researcher side:**
- declare a project intention
- submit a draft
- specify support needs
- follow their proposal through to submission

**Manager side:**
- view and track proposals
- manage support requests
- organize evaluations
- record decisions and reasons for rejection

**Dashboards:** indicators on proposed, submitted, accepted, and rejected projects, to make monitoring and decision-making easier.

> The specification is intentionally brief, like one from a real client: some features had to be clarified through research and follow-up questions.

## Work Organization

The project is divided into **objectives**. Each week, the teacher gives a new objective, which lets us practice
the new technologies we are learning (HTML, CSS, JavaScript, jQuery, PHP, etc.).

# Objectives
# Objective 01:
Create the structure of a complete HTML page representing the first step of a project holder's journey, with the following elements:

1. A title and a welcome image spanning the full width of the page.
2. Organize the page into several sections.
3. Define sections for a navigation menu. Use HTML to build a simple navigation bar with the following elements:
   1. Main menu: Home, Calls, Project, Mobility, About, Contact
   2. Secondary menu: Calls (Horizons, Erasmus, Prima), Project (Horizon, CBHE, PNR, CNEPRU), Mobility (National, Erasmus, Exchange)
4. Create the project proposal form:
   a. Add the project information;
   b. Allow the selection of the relevant program and call;
   c. Include partner information;
   d. Add the support needs;
   e. Provide for document upload;
   f. Add the Save Draft and Submit buttons.
5. The project members must be implemented in a table with their grade and role (common information must be merged).
6. Add a video of your choice to the home page.
7. Add a contact link to an email address at the bottom of the page.
# objective 02:
Create an external CSS file for the HTML page.
1. Clearly distinguish the important information.
2. The page title must be large, bold, italic, and use a fantasy font.
3. Organize the different sections of the form and improve the presentation of the fields.
4. Create a selector for the first row and one for the first column of a table,
   The background color of these rows must be light gray.
6. Tables must have dotted borders, and the rows of the table body must have alternating background colors.
# objective 03:
Make the menu appear horizontally at the top of the home page. The menu must have a background color different from the rest of the site, 
and must always stay visible in the active window, even when the user scrolls down the page.
The level 2 items (submenus) must only appear when the mouse cursor hovers over the corresponding item of the parent menu.
# objective 04:
Replace the home image with a slideshow of 4 images.

1. Each image takes the width of the page, with a 5% margin on the sides.
2. The images are separated by a 2% black gap.
3. The slideshow scrolls from left to right at a relatively slow speed.
4. The slideshow loops continuously, and only hovering over it stops it.
5. Make the site adapted to smartphones (responsive).
## objective 05:
In the project's web application, using only HTML, CSS and native JavaScript (no libraries), create a form that allows us to add a new row to the table.
## objective 06:
Reprogram the "add a row to the table" feature, this time using the jQuery library.
Implement sorting and search features for each column using jQuery.
## objective 07 & 08:
-To prevent just anyone from submitting a project, add a registration and login interface that only accepts ESI email addresses. The form only appears for logged-in users.
-We want to give the site an administrator interface. For this, the submission of a new request will be visible in a table on the administrator side.
-The administrator account is accessible only with a username and a password. The purpose of this page is to manage project support requests.
-A list of projects, sorted by date by default, will be displayed on the submission management page. All the information will be presented in a table.
-The administrator will also be able to manage the registered users.
-Each submission can be edited, archived or deleted. The administrator can change the project status (submitted, reviewed, rejected, accepted) and can add remarks on the project.
-All data changes must be made in a database named "TDW".
-Incorporate AJAX on the client side to dynamically load and update the submissions table without reloading the page.
## objective 09:
Transform the Login, Logout and Register features of the lab's web application so that they follow an MVC architecture.

1. These features can be grouped in a single class.
2. Database access must be designed in a separate class.
3. The views must be designed as classes, not as separate files.


Each folder contains the version of the site at the end of the corresponding objective.

## Technologies Used

- HTML5, CSS3
- JavaScript, jQuery 4.0.0
- PHP
- AJAX
- MySQL

## Running the Project

1. Clone the repository: `git clone  https://github.com/AHLEMSE/TpWeb`
2. For static pages: open `index.html` in a browser.
3. For objectives with PHP:place the folder in `htdocs` (XAMPP) or `www` (WAMP), start Apache [and MySQL], then open `http://localhost/TPW/objectifX/`.
   
