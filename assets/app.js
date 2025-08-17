import { Application } from '@hotwired/stimulus';
const application = Application.start();
import HelloController from './controllers/hello_controller';
application.register('hello', HelloController);


const context = require.context('./controllers', true, /\.js$/);
context.keys().forEach(key => {
  const controllerName = key.replace('./', '').replace('_controller.js', '');
  application.register(controllerName, context(key).default);
});