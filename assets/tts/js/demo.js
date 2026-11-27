 var events = [
    {'Date': new Date(2020, 11, 25), 'Title': 'Review Meeting with HCP'},
    {'Date': new Date(2020, 11, 23), 'Title': 'Meeting with Tata Projects'},
    {'Date': new Date(2020, 11, 27), 'Title': 'New Parliament Building Site Visit'},
];
var settings = {};
var element = document.getElementById('caleandar');
caleandar(element, events, settings);
