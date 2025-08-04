import './styles/app.scss';
import 'bootstrap';

import { startStimulusApp } from '@symfony/stimulus-bridge';


// Démarrage de l'application Stimulus
const app = startStimulusApp()
// register any custom, 3rd party controllers here
// app.register('some_controller_name', SomeImportedController);
