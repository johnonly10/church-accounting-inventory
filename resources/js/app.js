// Pop-ups for pages with scripts of their own, such as the back office
import * as kit from './alerts/kit.js';
import './alerts/page.js';

const { Swal, bindRecordButtons, ...show } = kit;

window.Alerts = show;

const record = document.querySelector('[data-record-buttons]');
if (record) bindRecordButtons(record.dataset.recordButtons);
