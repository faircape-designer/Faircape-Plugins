const { src, dest, watch, series } = require('gulp');
const sass = require('gulp-sass')(require('sass'));
const postcss = require('gulp-postcss');
const autoprefixer = require('autoprefixer');
const cleanCSS = require('gulp-clean-css');
const sourcemaps = require('gulp-sourcemaps');
const rename = require('gulp-rename');

/* =========================
   PATHS
========================= */

const paths = {
  scss: {
    frontend: 'scss/frontend.scss',
    admin: 'scss/admin.scss',
    watch: 'scss/**/*.scss'
  },
  css: {
    frontend: 'frontend/',
    admin: 'admin/'
  }
};

/* =========================
   TASKS
========================= */

function buildFrontend() {
  return src(paths.scss.frontend)
    .pipe(sourcemaps.init())
    .pipe(sass().on('error', sass.logError))
    .pipe(postcss([autoprefixer()]))
    .pipe(cleanCSS())
    .pipe(rename({ basename: 'frontend', suffix: '.min' }))
    .pipe(sourcemaps.write('.'))
    .pipe(dest(paths.css.frontend));
}

function buildAdmin() {
  return src(paths.scss.admin)
    .pipe(sourcemaps.init())
    .pipe(sass().on('error', sass.logError))
    .pipe(postcss([autoprefixer()]))
    .pipe(cleanCSS())
    .pipe(rename({ basename: 'admin', suffix: '.min' }))
    .pipe(sourcemaps.write('.'))
    .pipe(dest(paths.css.admin));
}

function watchFiles() {
  watch(paths.scss.watch, series(buildFrontend, buildAdmin));
}

/* =========================
   EXPORTS
========================= */

exports.build = series(buildFrontend, buildAdmin);
exports.watch = watchFiles;
exports.default = exports.build;
