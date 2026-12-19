<h1>Chirper - backend</h1>

<h2>Table of contents</h2>
<ul>
    <li>Overview</li>
    <li>Tech stack</li>
    <li>Key features</li>
    <li>Project structure</li>
    <li>Installation</li>
    <li>Future improvements</li>
</ul>

<h3>Overview</h3>
<p>Chirper is a full-stack web application inspired by social media platforms, allowing users to create, view, edit and delete short-form posts (Chirps). This repository contains the backend application, built with PHP and Laravel, providing a RESTful API consumed by a separate Next.js frontend. It uses PostgreSQL, hosted on Neon, for persistent data storage. The API handles user registration and authentication, Chirp management and data validation. Authentication is implemented using Laravel Sanctum's session-based authentication, with cookie-based authentication and CSRF protection to secure communication between the frontend and backend. The project was developed to explore modern backend development practices, including REST API design, database relationships, request validation, authentication, authorisation and API resource transformation.</p>

<h3>Tech stack</h3>

![PHP](https://img.shields.io/badge/PHP-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-FF2D20?logo=laravel&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-4169E1?logo=postgresql&logoColor=white)
![Neon](https://img.shields.io/badge/Neon-00E599?logo=neon&logoColor=black)
![VS Code](https://img.shields.io/badge/VS%20Code-007ACC?logo=visualstudiocode&logoColor=white)
![GitHub](https://img.shields.io/badge/GitHub-181717?logo=github&logoColor=white)

<h3>Key features</h3>
<h3>PHP</h3>
<ul>
    <li><p><strong>Object-Oriented Programming - </strong>Used classes, methods and object-oriented principles to structure application logic within controllers, models and API resources.</p></li>
    <li><p><strong>Type Declarations - </strong>Applied parameter types, return types and property types to improve code clarity and enforce type safety.</p></li>
    <li><p><strong>Strict Return Types - </strong>Used explicit return types, including void, array, JsonResponse and Eloquent relationship types, to define expected method outputs.</p></li>
    <li><p><strong>PHP Attributes - </strong>Utilised PHP attributes, including Laravel's Fillable and Hidden model attributes, to configure model behaviour through native PHP syntax.</p></li>
    <li><p><strong>Namespaces and Imports - </strong>Used namespaces and use statements to organise classes, manage dependencies and avoid naming conflicts.</p></li>
    <li><p><strong>Associative Arrays - </strong>Used associative arrays to structure configuration, validation rules, model data and JSON API responses.</p></li>
    <li><p><strong>Exception Handling - </strong>Worked with exception handling and Laravel's exception mechanisms to manage unsuccessful operations and application errors.</p></li>
</ul>

<h3>Laravel</h3>
<ul>
    <li><p><strong>Object-Oriented Programming - </strong>Used classes, methods and object-oriented principles to structure application logic within controllers, models and API resources.</p></li>
    <li><p><strong>Type Declarations - </strong>Applied parameter types, return types and property types to improve code clarity and enforce type safety.</p></li>
    <li><p><strong>Strict Return Types - </strong>Used explicit return types, including void, array, JsonResponse and Eloquent relationship types, to define expected method outputs.</p></li>
    <li><p><strong>PHP Attributes - </strong>Utilised PHP attributes, including Laravel's Fillable and Hidden model attributes, to configure model behaviour through native PHP syntax.</p></li>
    <li><p><strong>Namespaces and Imports - </strong>Used namespaces and use statements to organise classes, manage dependencies and avoid naming conflicts.</p></li>
    <li><p><strong>Associative Arrays - </strong>Used associative arrays to structure configuration, validation rules, model data and JSON API responses.</p></li>
    <li><p><strong>Exception Handling - </strong>Worked with exception handling and Laravel's exception mechanisms to manage unsuccessful operations and application errors.</p></li>
</ul>

<h3>Project structure</h3>
<p>The project structure highlights the architectural approach, folder organisation, and naming conventions that support a scalable and maintainable codebase.</p>

<details>
<summary>chirper-be</summary>

- app
  - Http
    - Controllers
      - Api
        - AuthController.php
        - ChirpController.php
      - Controller.php
    - Resources
      - ChirpResource.php
      - UserResource.php
  - Models
    - Chirp.php
    - User.php
  - Policies
    - ChirpPolicy.php
- routes
  - api.pjp
  - ...

</details>

<h3>Set up & Installation</h3>
<p>To clone and start the project open a command line terminal and run the following commands in the order provided:</p>
<ol>
  <li>git clone https://github.com/NorthernWolf22/chirper-be.git</li>
  <li>cd chirper-be</li>
  <li>npm install</li>
  <li>npm run dev</li>
</ol>

<h3>Future improvements</h3>
<ul>
  <li>TBC</li>
</ul>