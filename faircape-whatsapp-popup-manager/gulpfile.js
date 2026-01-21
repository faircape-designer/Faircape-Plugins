const gulp = require('gulp');
const sass = require('gulp-sass')(require('sass'));
const cleanCSS = require('gulp-clean-css');
const uglify = require('gulp-uglify');
const rename = require('gulp-rename');

/**
 * Paths
 */
const paths = {
    scss: 'assets/scss/**/*.scss',
    js: 'assets/js/*.js'
};

/**
 * Compile SCSS
 */
function styles() {
    return gulp.src('assets/scss/main.scss')
        .pipe(sass().on('error', sass.logError))
        .pipe(cleanCSS())
        .pipe(rename({ suffix: '.min' }))
        .pipe(gulp.dest('assets/dist/css'));
}

/**
 * Minify JS
 */
function scripts() {
    return gulp.src(paths.js)
        .pipe(uglify())
        .pipe(rename({ suffix: '.min' }))
        .pipe(gulp.dest('assets/dist/js'));
}

/**
 * Watch files
 */
function watchFiles() {
    gulp.watch(paths.scss, styles);
    gulp.watch(paths.js, scripts);
}

/**
 * Public tasks
 */
exports.styles = styles;
exports.scripts = scripts;
exports.watch = watchFiles;
exports.default = gulp.series(styles, scripts, watchFiles);
