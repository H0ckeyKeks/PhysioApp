function initCalendar() {
    if (typeof FullCalendar === 'undefined') {
        console.log('FullCalendar noch nicht geladen, warte...');
        setTimeout(initCalendar, 100);
        return;
    }

    const calendarEl = document.getElementById('calendar-holder');

    if (!calendarEl) {
        console.error('calendar-holder nicht gefunden!');
        return;
    }

    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'timeGridWeek',
        locale: 'de',
        firstDay: 1,
        slotMinTime: '08:00:00',
        slotMaxTime: '18:00:00',
        height: 'auto',
        contentHeight: 800,

        // Consistent time format
        'slotLabelFormat': {
            hour : '2-digit',
            minute : '2-digit',
            hour12 : false
        },

        'eventTimeFormat': {
            hour: '2-digit',
            minute: '2-digit',
            hour12: false
        },

        headerToolbar: {
            start: 'prev,next today',
            center: 'title',
            end: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
        },

        buttonText: {
            today: 'Heute',
            month: 'Monat',
            week: 'Woche',
            day: 'Tag',
            list: 'Liste'
        },

        allDayText: 'Ganztags',

        eventSources: [
            {
                url: '/fc-load-events',
                method: 'POST',
                extraParams: {
                    filters: JSON.stringify({})
                },
                failure: function() {
                    alert('Fehler beim Laden der Termine!');
                }
            }
        ],

        timeZone: 'Europe/Berlin',

        eventClick: function(info){
            info.jsEvent.preventDefault();
            if (info.event.url){
                window.location.href = info.event.url;
            }
        },

        dateClick: function(info){
            const dateTime = info.dateStr;
            window.location.href = '/appointment/new?datetime=' + encodeURIComponent(dateTime);
        },

        eventDidMount: function(info){
            let startTime = info.event.start.toLocaleTimeString('de-DE', {
                hour: '2-digit',
                minute: '2-digit'
            });

            let endTime = info.event.end ? info.event.end.toLocaleTimeString('de-DE', {
                hour: '2-digit',
                minute: '2-digit'
            }) : '';

            info.el.setAttribute('title', startTime + ' - ' + endTime);
        },

        weekends: false,

        businessHours: {
            daysOfWeek: [1, 2, 3, 4, 5],
            startTime: '08:00',
            endTime: '18:00',
        },

        slotDuration: '00:10:00',
    });


    calendar.render();
    console.log('Kalender erfolgreich gerendert!');

    setTimeout(function() {
        const cols = document.querySelectorAll('.fc-scrollgrid colgroup col');
        console.log('Gefundene col-Elemente:', cols.length);
        cols.forEach(function(col, index) {
            console.log('Col', index, 'alte Breite:', col.style.width);
            col.style.width = '80px';
            col.style.minWidth = '80px';
            console.log('Col', index, 'neue Breite:', col.style.width);
        });

        // Remove text overflow
        const span = document.querySelector('.fc-timegrid-axis-cushion');
        if (span) {
            span.style.overflow = 'visible';
            span.style.textOverflow = 'clip';
            span.style.maxWidth = 'none';
            span.style.width = '100%';

            // Adjust parent
            if (span.parentElement) {
                span.parentElement.style.overflow = 'visible';
                span.parentElement.style.maxWidth = 'none';
            }

            console.log('Text-Overflow behoben!');
        }

        // Text will be centered
        const allTimeLabels = document.querySelectorAll('.fc-timegrid-slot-label-cushion');
        console.log('Gefundene Zeitlabels:', allTimeLabels.length);
        allTimeLabels.forEach(function(label) {
            label.style.setProperty('text-align', 'center', 'important');
        });

        // "Ganztags" will also be centered
        const ganztags = document.querySelector('.fc-timegrid-axis-cushion');
        if (ganztags) {
            ganztags.style.setProperty('text-align', 'center', 'important');
        }

        console.log('Alle Labels zentriert!');
    }, 100);
}


if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initCalendar);
} else {
    initCalendar();
}
