 var events = [
    {'Date': new Date(2021, 0, 6), 'Title': 'Centralvista Review Meeting'},
    {'Date': new Date(2021, 0, 14), 'Title': 'Centralvista Review Meeting'},
    {'Date': new Date(2021, 0, 13), 'Title': 'Internal Review'},
    {'Date': new Date(2021, 0, 20), 'Title': 'Internal Review'},
];
var settings = {};
var element = document.getElementById('caleandar');
caleandar(element, events, settings);
