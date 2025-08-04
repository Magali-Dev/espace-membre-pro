const Encore = require('@symfony/webpack-encore');
const path = require('path');

if (!Encore.isRuntimeEnvironmentConfigured()) {
    Encore.configureRuntimeEnvironment(process.env.NODE_ENV || 'dev');
}

Encore
    .setOutputPath('public/build/')
    .setPublicPath('/build')
    .addEntry('app', './assets/app.js')
    .enableSingleRuntimeChunk()
    .cleanupOutputBeforeBuild()
    .enableSourceMaps(!Encore.isProduction())
    .enableVersioning(Encore.isProduction())
    
    // Configuration Babel corrigée
    .configureBabel((config) => {
        config.presets = [
            ['@babel/preset-env', {
                useBuiltIns: 'usage',
                corejs: 3
            }]
        ];
    })
    
    // Configuration Sass
    .enableSassLoader(options => {
    options.sassOptions = {
    quietDeps: true, // Masque les warnings des dépendances
    outputStyle: Encore.isProduction() ? 'compressed' : 'expanded'
  };
  options.implementation = require('sass');
})
    
    // Configuration Stimulus
    // .addAliases({
    //     '@symfony/stimulus-bridge/controllers.json$': path.resolve(__dirname, 'assets/controllers.json')
    // })
    .enableStimulusBridge('./assets/controllers.json');

module.exports = Encore.getWebpackConfig();