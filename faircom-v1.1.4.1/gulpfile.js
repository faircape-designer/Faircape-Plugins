const { src, dest, watch, series, parallel } = require('gulp');
const sass = require('gulp-sass')(require('sass'));
const concat = require('gulp-concat');
const terser = require('gulp-terser');
const cleanCSS = require('gulp-clean-css');
const sourcemaps = require('gulp-sourcemaps');
const plumber = require('gulp-plumber');
const rename = require('gulp-rename');
const postcss = require('gulp-postcss');
const autoprefixer = require('autoprefixer');
const del = require('del');

const paths = {
  styles: {
    src: 'public/src/scss/faircom-public.scss',
    watch: ['public/src/scss/**/*.scss', 'public/scss/**/*.scss'],
    dest: 'public/css',
    filename: 'faircom-public.css'
  },
  scripts: {
    src: [
      'public/src/js/faircom-public-form.js',
      'public/src/js/map.js',
      'public/src/js/provider-cards.js',
      'public/src/js/provider-dropdown.js'
    ],
    watch: ['public/src/js/**/*.js'],
    dest: 'public/js',
    filename: 'faircom-fibre.js'
  },
  admin: {
    scripts: 'admin/js/faircom-admin.js',
    styles: 'admin/css/faircom-admin.css'
  }
};

function clean() {
  return del([
    'public/css/faircom-public.css',
    'public/css/faircom-public.css.map',
    'public/js/faircom-fibre.js',
    'public/js/faircom-fibre.js.map',
    'admin/js/faircom-admin.js.map',
    'admin/css/faircom-admin.css.map'
  ]);
}

function styles() {
  return src(paths.styles.src, { allowEmpty: false })
    .pipe(plumber())
    .pipe(sourcemaps.init())
    .pipe(
      sass({
        includePaths: ['public/src/scss'],
        outputStyle: 'expanded'
      }).on('error', sass.logError)
    )
    .pipe(postcss([autoprefixer()]))
    .pipe(cleanCSS({ level: 2 }))
    .pipe(rename(paths.styles.filename))
    .pipe(sourcemaps.write('.'))
    .pipe(dest(paths.styles.dest));
}

function scripts() {
  return src(paths.scripts.src, { allowEmpty: false })
    .pipe(plumber())
    .pipe(sourcemaps.init())
    .pipe(concat(paths.scripts.filename, { newLine: '\n\n' }))
    .pipe(terser({
      compress: true,
      mangle: true
    }))
    .pipe(sourcemaps.write('.'))
    .pipe(dest(paths.scripts.dest));
}

function adminScripts() {
  return src(paths.admin.scripts, { allowEmpty: true })
    .pipe(plumber())
    .pipe(sourcemaps.init())
    .pipe(terser({
      compress: true,
      mangle: true
    }))
    .pipe(sourcemaps.write('.'))
    .pipe(dest('admin/js'));
}

function adminStyles() {
  return src(paths.admin.styles, { allowEmpty: true })
    .pipe(plumber())
    .pipe(sourcemaps.init())
    .pipe(cleanCSS({ level: 2 }))
    .pipe(sourcemaps.write('.'))
    .pipe(dest('admin/css'));
}

function watchFiles() {
  watch(paths.styles.watch, styles);
  watch(paths.scripts.watch, scripts);
  watch(paths.admin.scripts, adminScripts);
  watch(paths.admin.styles, adminStyles);
}

const build = parallel(styles, scripts, adminScripts, adminStyles);

exports.clean = clean;
exports.styles = styles;
exports.scripts = scripts;
exports.adminScripts = adminScripts;
exports.adminStyles = adminStyles;
exports.watch = series(build, watchFiles);
exports.build = series(clean, build);
exports.default = exports.build;
