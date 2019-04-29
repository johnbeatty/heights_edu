// import external dependencies
import 'jquery';

// Import everything from autoload
import "./autoload/**/*"

// import local dependencies
import Router from './util/Router';
import common from './routes/common';
import home from './routes/home';
import aboutUs from './routes/about';
import templateSidebarFixed from './routes/fixedSidebar';
import templateCourses from './routes/courses';
import templateSportsData from './routes/sportsDirectory';
import singleSport from './routes/sports';
import templateAuthors from './routes/authors';
import templateCamps from './routes/camps';
import templateSummerAssignments from './routes/summerAssignments';
import error404 from './routes/404.js';

/** Populate Router instance with DOM routes */
const routes = new Router({
  // All pages
  common,
  // Home page
  home,
  // About Us page, note the change from about-us to aboutUs.
  aboutUs,
  // Fixed Sidebar Template
  templateSidebarFixed,
  // Browse Courses Template
  templateCourses,
  // Sports Directory Template
  templateSportsData,
  // Single Sports Template
  singleSport,
  // Faculty & Staff Directory Template
  templateAuthors,
  // Camps Template
  templateCamps,
  // Summer Assignments Template
  templateSummerAssignments,
  // 404 page
  error404,
});

// import FontAwesome
import { library, dom } from '@fortawesome/fontawesome-svg-core';
// import the icons
import { faFacebook, faTwitterSquare, faLinkedin } from "@fortawesome/free-brands-svg-icons";
// add the imported icons to the library
library.add(faFacebook, faTwitterSquare, faLinkedin);

// tell FontAwesome to watch the DOM and add the SVGs when it detects icon markup
dom.watch();

// Load Events
jQuery(document).ready(() => routes.loadEvents());
