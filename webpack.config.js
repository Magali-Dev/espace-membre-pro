const Encore = require('@symfony/webpack-encore');
const path = require('path');

// Environnement de base
if (!Encore.isRuntimeEnvironmentConfigured()) {
    Encore.configureRuntimeEnvironment(process.env.NODE_ENV || 'dev');
}

// Configuration principale
Encore
    // Paramètres de base
    .setOutputPath('public/build/')
    .setPublicPath('/build')
    .addEntry('app', './assets/app.js')
    .enableSingleRuntimeChunk()
    .cleanupOutputBeforeBuild()
    .enableBuildNotifications()
    .enableSourceMaps(!Encore.isProduction())
    .enableVersioning(Encore.isProduction())

    // Configuration Babel optimisée
    .configureBabelPresetEnv((config) => {
        config.useBuiltIns = 'usage';
        config.corejs = 3;
        config.targets = 'defaults';
    })

    // Configuration Sass/SCSS
    Encore
  .enableSassLoader(options => {
    options.sassOptions = {
        quietDeps: true,
        includePaths: ['node_modules']
    }


    options.additionalData = `
        @import "~bootstrap/scss/functions";
        @import "~bootstrap/scss/variables";
        @import "~bootstrap/scss/mixins";
    `;
    options.implementation = require('sass');
    return options;
})
    // Intégration Stimulus
    .enableStimulusBridge('./assets/controllers.json')

    // Optimisations de production
    .configureTerserPlugin(options => {
        if (Encore.isProduction()) {
            options.terserOptions = {
                output: {
                    comments: false
                },
                compress: {
                    drop_console: true
                }
            };
        }
    })

    // Configuration des images
    .copyFiles({
        from: './assets/images',
        to: 'images/[path][name].[hash:8].[ext]'
    })

    // Features optionnelles
    .enablePostCssLoader()
    .enableIntegrityHashes(Encore.isProduction())
    .autoProvidejQuery();

// Export final
const config = Encore.getWebpackConfig();

// Configuration supplémentaire si nécessaire
config.resolve = {
    ...config.resolve,
    alias: {
        ...config.resolve.alias,
        '@': path.resolve(__dirname, 'assets'),
        '~bootstrap': path.resolve(__dirname, 'node_modules/bootstrap')
    },
    extensions: ['.js', '.jsx', '.vue', '.ts', '.tsx']
};

module.exports = config;