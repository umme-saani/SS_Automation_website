'use strict';

const gulp = require('gulp'),
	sass = require('gulp-sass'),
    concat = require('gulp-concat'),
    uglify = require('gulp-uglify'),
    babel = require('gulp-babel'),
    chalk = require('chalk'),
	autoprefixer = require('gulp-autoprefixer');

sass.compiler = require('node-sass');

gulp.task('scss', function () {
	return gulp.src('public/assets/scss/style.scss')
		.pipe(sass({
            outputStyle: 'compressed',
            precision: 15,
            sourceMap: true
        }).on('error', function (e) {
			this.emit('end');
			console.log(chalk.bgRed('SCSS error'), chalk.red(e));
        }))
        .pipe(autoprefixer({
            cascade: false,
            flexbox: true
        }))
        .pipe(gulp.dest('public/assets/css'));
});

gulp.task('scripts_common', function () {
    return gulp.src(['public/assets/js/common.js'])
        .pipe(concat('common.js'))
        .pipe(babel({
            presets: ['@babel/env']
        }).on('error', function (e) {
            this.emit('end');
            console.log(chalk.bgRed('ERROR in transpiling - common:'), chalk.red(e));
        }))
        .pipe(uglify().on('error', function (e) {
            this.emit('end');
            console.log(chalk.bgRed('JS Uglify error - common: '), chalk.red(e));
        }))
        .pipe(gulp.dest('public/assets/build'));
});

gulp.task('scripts', function () {
    return gulp.src('public/assets/js/custom/**/*.js')
        .pipe(babel({
            presets: ['@babel/env']
        }).on('error', function (e) {
            this.emit('end');
            console.log(chalk.bgRed('ERROR in transpiling - custom:'), chalk.red(e));
        }))
        .pipe(uglify().on('error', function (e) {
            this.emit('end');
            console.log(chalk.bgRed('JS Uglify error - custom: '), chalk.red(e));
        }))
        .pipe(gulp.dest('public/assets/build'));
});

gulp.task('watch', function () {
	gulp.watch('publoc/assets/scss/**/*.scss', gulp.series('scss'));
    gulp.watch(['public/assets/js/lib/*.js'], gulp.series('scripts_common'));
    gulp.watch(['public/assets/js/custom/**/*.js'], gulp.series('scripts'));
});

gulp.task('default', gulp.parallel('scss', 'scripts_common', 'scripts', 'watch'));