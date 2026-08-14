<?php

session_start();

//dodělat authentikaci pres php a ne JS maybe

require "classes/Auth.php";
require "classes/Database.php";
require "api/fetch_event.php";

Auth::isLoggedIn();

$db = Database::getInstance();

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="css/general.css" />
  <link rel="stylesheet" href="css/header.css" />
  <link rel="stylesheet" href="css/mainpage.css" />
  <link rel="stylesheet" href="css/according.css" />
  <link rel="stylesheet" href="css/modal.css" />
  <link rel="stylesheet" href="css/finance.css" />
  <link rel="stylesheet" href="css/events.css" />
  <link rel="stylesheet" href="css/stats.css" />
  <link rel="stylesheet" href="css/footer.css" />

  <script
    src="https://kit.fontawesome.com/9ab3f50bd2.js"
    crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <title>RaveTrack</title>
</head>

<body>
  <header>

    <div class="logo">
      <a href="mainpage.php">
        <img src="img/logo.png" alt="RaveTrack" />
      </a>
    </div>

    <nav>
      <ul>
        <li>
          <form action="admin/logout.php" method="post">
            <button type="submit">Sign-out</button>
          </form>
        </li>
      </ul>
    </nav>

  </header>

  <main>
    <section class="section1">
      <div class="events-container">
        <header class="add-event-bar">
          <button class="add-event-btn">Add Event</button>

          <!-- filter button -->
          <button class="filter-event-btn" id="sortToggleBtn">
            <img
              src="img/icons8-filter-96.png"
              alt="Filter" />
          </button>

          <!-- SORT MENU -->
          <div class="sort-container" id="sortContainer">
            <label for="sortSelect" class="sort-label">Sort by:</label>
            <select id="sortSelect" class="sort-select">
              <option value="date">📅 Date</option>
              <option value="genre">🎧 Genre</option>
              <option value="city">🏙️ City</option>
              <option value="country">🌍 Contry</option>
              <option value="rating">🏅 Rating</option>
            </select>
          </div>
        </header>
        <ul class="events">

        </ul>
      </div>
    </section>


    <!-- Add Event Modal -->
    <div
      class="modal"
      id="addEventModal"
      role="dialog"
      aria-labelledby="addEventTitle">
      <div class="modal-backdrop"></div>
      <div class="modal-panel" role="document">
        <header class="modal-header">
          <h3 id="addEventTitle">Add event</h3>
          <button
            type="button"
            id="add-modal-close"
            class="modal-close"
            aria-label="Zavřít">
            ✕
          </button>
        </header>

        <form id="addEventForm" class="modal-form" autocomplete="off" method="POST">
          <!-- action="classes/add_event.php" -->

          <label for="evt-title">Name of the event</label>
          <input
            id="evt-title"
            name="title"
            type="text"
            placeholder="example: Liquicity"
            required />

          <label for="evt-genre">Genre</label>
          <select id="evt-genre" name="genre" required>
            <option value="" disabled selected>Choose style</option>
            <option>Drum&Bass</option>
            <option>Hard Techno</option>
            <option>Techno</option>
            <option>House</option>
            <option>Dubstep</option>
            <option>Hardcore</option>
            <option>Tekkno</option>
            <option>Rap</option>
            <option>Other</option>
          </select>

          <label for="evt-city">City</label>
          <input
            id="evt-location"
            name="location"
            type="text"
            placeholder="example: Prague"
            required />

          <label for="evt-country">Contry</label>
          <input
            id="evt-country"
            name="country"
            type="text"
            placeholder="example: Czechia"
            required />

          <label for="evt-date">Date</label>
          <input id="evt-date" name="date" type="date" required />

          <label for="evt-rating">Rating</label>
          <select name="rating" id="evt-rating" required>
            <option value="">Select rating of the event</option>
            <option value="5">⭐⭐⭐⭐⭐</option>
            <option value="4">⭐⭐⭐⭐</option>
            <option value="3">⭐⭐⭐</option>
            <option value="2">⭐⭐</option>
            <option value="1">⭐</option>
          </select>

          <div class="modal-actions">
            <button
              type="button"
              id="add-modal-cancel"
              class="btn secondary cancel-btn">
              Cancel
            </button>
            <button type="submit" class="btn primary">Add event</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Edit Event Modal -->
    <div class="modal" id="editEventModal" role="dialog" aria-labelledby="editEventTitle">
      <div class="modal-backdrop"></div>
      <div class="modal-panel" role="document">
        <header class="modal-header">
          <h3 id="editEventTitle">Edit event</h3>
          <button type="button" id="edit-modal-close" class="modal-close" aria-label="Close">✕</button>
        </header>

        <form method="POST" id="editEventForm" class="modal-form" autocomplete="off">

          <label for="edit-title">Name of the event</label>
          <input id="edit-title" name="title" type="text" placeholder="Např. Liquicity" required />

          <label for="edit-genre">Genre</label>
          <select id="edit-genre" name="genre" required>
            <option value="" disabled selected>Choose genre</option>
            <option>Drum&Bass</option>
            <option>Hard Techno</option>
            <option>Techno</option>
            <option>House</option>
            <option>Dubstep</option>
            <option>Hardcore</option>
            <option>Tekkno</option>
            <option>Rap</option>
            <option>Other</option>
          </select>

          <label for="edit-location">City</label>
          <input id="edit-location" name="location" type="text" placeholder="Např. Praha" required />

          <label for="edit-country">Contry</label>
          <input id="edit-country" name="country" type="text" placeholder="Např. Czech Republic" required />

          <label for="edit-date">Date</label>
          <input id="edit-date" name="date" type="date" required />

          <label for="edit-rating">Rating</label>
          <select name="rating" id="edit-rating" required>
            <option value="">Select rating of the event</option>
            <option value="5">⭐⭐⭐⭐⭐</option>
            <option value="4">⭐⭐⭐⭐</option>
            <option value="3">⭐⭐⭐</option>
            <option value="2">⭐⭐</option>
            <option value="1">⭐</option>
          </select>

          <div class="modal-actions">
            <button type="button" id="edit-modal-cancel" class="btn secondary cancel-btn">Cancel</button>
            <button type="submit" class="btn primary" >Save changes</button>
          </div>

        </form>
      </div>
    </div>


    <!-- SECTION 2 – STATISTICS OVERVIEW -->
    <section class="stats-section section2 my-scope">

      <!-- OVERVIEW STATS (TOP ROW) -->
      <div>
        <div class="stats-overview-label panel">
          <h3>🔴Overview</h3>
          <i class="fa-solid fa-chevron-down accordion" style="font-size: 22px"></i>
        </div>

        <div class="stats-overview panel">
          <!-- Total events -->
          <div class="overview-box">
            <h3>🔢Total events</h3>
            <p id="stats-total-events-value" class="overview-value"></p>
            <span id="stats-total-events-label" class="overview-label">events attended</span>
          </div>

          <!-- Average rating -->
          <div class="overview-box">
            <h3>⭐Average rating</h3>
            <p id="stats-average-rating-value" class="overview-value">4.4</p>
            <span id="stats-average-rating-label" class="overview-label">overall rating</span>
          </div>

          <!-- Best rated genre -->
          <div class="overview-box">
            <h3>🏆Best rated genre</h3>
            <p id="stats-best-genre-value" class="overview-value">Drum &amp; Bass</p>
            <span id="stats-best-genre-label" class="overview-label">highest avg rating</span>
          </div>

          <!-- Most visited city -->
          <div class="overview-box" id="stats-most-city-box">
            <h3>📍 Most visited city</h3>
            <p id="stats-most-city-value" class="overview-value"></p>
            <span id="stats-most-city-count" class="overview-label"></span>
          </div>
        </div>
      </div>

      <div>
        <div class="stats-general-label panel">
          <h3>🔵General</h3>

          <i class="fa-solid fa-chevron-down accordion" style="font-size: 22px"> </i>

        </div>
        <div class="stats-distribution">
          <div class="stats-donut">
            <h3>🎶Events by genre</h3>
            <div class="genrePie">
              <canvas id="genrePie"></canvas>
            </div>
            <ul id="stats-genre-legend" class="stats-legend"></ul>
          </div>

          <div class="stats-column">
            <!-- Rating distribution -->
            <div class="stats-box">
              <h3>🏅Rating distribution</h3>
              <ul id="stats-rating-list" class="rating-list">
                <li data-rating="1">⭐ <span data-rating-count></span></li>
                <li data-rating="2">⭐⭐ <span data-rating-count></span></li>
                <li data-rating="3">⭐⭐⭐ <span data-rating-count></span></li>
                <li data-rating="4">⭐⭐⭐⭐ <span data-rating-count></span></li>
                <li data-rating="5">⭐⭐⭐⭐⭐ <span data-rating-count></span></li>
              </ul>
            </div>

            <!-- Events by country -->
            <div class="stats-box">
              <h3>🌍Events by country</h3>

              <ul id="stats-country-list" class="stats-list">
              </ul>
            </div>

            <!-- Best month -->
            <div class="stats-box" id="stats-best-month">
              <h3>🔥Best month</h3>
              <p id="stats-best-month-value" class="overview-value"></p>
              <span id="stats-best-month-rating" class="overview-label"></span>
            </div>

            <!-- User score -->
            <div class="stats-box" id="stats-best-month">
              <h3>👾Rave title</h3>
              <p id="rave-title"></p>
            </div>
          </div>
        </div>
      </div>

      <div>

        <div class="stats-finance-label panel">
          <h3>🟢 Finance</h3>

          <!-- otevřená sekce -->
          <i class="fa-solid fa-chevron-down accordion" style="font-size: 22px"></i>
        </div>

        <div class="stats-finance">

          <div class="finance-box">
            <h4>💰 Total spent</h4>
            <p id="finance-total-spent">0 Kč</p>
          </div>

          <div class="finance-box">
            <h4>🎟️ Average cost</h4>
            <p id="finance-average-cost">0 Kč</p>
          </div>

          <div class="finance-box">
            <h4>🏆 Most expensive event</h4>
            <p id="finance-most-expensive-event">-</p>
          </div>

          <div class="finance-box">
            <h4>🚗 Transport</h4>
            <p id="finance-transport-costs">0 Kč</p>
          </div>

          <div class="finance-box">
            <h4>🏨 Accommodation</h4>
            <p id="finance-accommodation-costs">0 Kč</p>
          </div>

          <div class="finance-box">
            <h4>🍺 Other</h4>
            <p id="finance-other-costs">0 Kč</p>
          </div>

        </div>
      </div>


    </section>

  </main>

  <footer>
    <p>&copy; RaveTrack by FilaTorrent</p>
  </footer>

  <script defer src="js/global/classes.js?<? echo filemtime("js/global/classes.js") ?>"></script>
  <script defer src="js/global/variables.js?<? echo filemtime("js/global/variables.js") ?>"></script>
  <script defer src="js/modal/modal.js?<? echo filemtime("js/modal/modal.js") ?>"></script>
  <script defer src="js/modal/accordion.js?<? echo filemtime("js/modal/accordion.js") ?>"></script>
  <script defer src="js/modal/sortmenu.js?<? echo filemtime("js/modal/sortmenu.js") ?>"></script>
  <script defer src="js/events/events.js?<? echo filemtime("js/events/events.js") ?>"></script>

</body>

</html>