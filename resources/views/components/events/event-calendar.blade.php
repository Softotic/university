<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/fullcalendar.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    /* Calendar container */
    #full_calendar_events {
        background: #ffffff00;
        border-radius: 10px;
    }

    /* Toolbar */
    .fc-toolbar {
        padding: 8px;
        margin-bottom: 10px !important;
        background: #1ED085
    }
    .fc-toolbar h2 {
        font-size: 1.1rem;
        font-weight: 600;
        margin: 0;
        color: #ffffff;
    }

    /* Buttons */
    .fc-button {
        background: #fff !important;
        border: 1px solid #ddd !important;
        border-radius: 30px !important;
        height: 36px !important;
        line-height: 34px !important;
        padding: 0 16px !important;
        font-size: 0.85rem;
        color: #333 !important;
        font-weight: 500;
        box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        transition: all 0.25s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin: 0 4px;
    }
    .fc-button:hover {
        background:  #ffff00!important;
        color: #000 !important;
        border-color: #22be39 !important;
        box-shadow: 0 4px 10px rgba(9, 177, 1, 0.3);
    }
    .fc-state-active {
        background: #ff0000 !important;
        border-color: #13855c !important;
        color: #fff !important;
        box-shadow: 0 4px 12px rgba(28,200,138,0.3);
    }

    .fc th {
        background: #212529
         color: #fff !important;
        border: 1px solid #f1f1f1 !important;
    }

    /* Grid */
    .fc td {
        border: 1px solid #f1f1f1 !important;
    }
    .fc-today {
    background: rgba(78, 114, 223, 0.883) !important; /* Light background */
    border: 2px solid #4e73df !important; /* Blue border */
    border-radius: 6px;
    font-weight: 700;
    box-shadow: 0 0 8px rgba(78, 115, 223, 0.3); /* Soft glow */
    color: #000 !important;
    }


    /* Events */
    .fc-event {
        background: linear-gradient(135deg, #4e73df, #224abe) !important;
        border: none !important;
        border-radius: 8px !important;
        padding: 4px 8px !important;
        font-size: 0.85rem;
        font-weight: 600;
        color: #fff !important;
        box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .fc-event:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(0,0,0,0.25);
        opacity: 0.95;
    }

    /* Toastr */
    .toast-success {
        background: linear-gradient(135deg, #1cc88a, #13855c) !important;
        border-radius: 8px;
        font-weight: 600;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }

    .form-control-plaintext {
        font-weight: 600;
        padding-top: 0.375rem;
        margin-bottom: 0;
    }

</style>

<div id='full_calendar_events'></div>
<!-- Modal for Add/Edit/View Event -->
<div class="modal fade" id="eventModal" tabindex="-1" aria-labelledby="eventModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-3 shadow">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="eventModalLabel">Event</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="eventForm">
          <input type="hidden" id="event_id">

          <!-- Title -->
          <div class="mb-3">
            <label class="form-label">Event Title</label>
            <input type="text" id="event_name" class="form-control" required>
            <p id="event_name_text" class="form-control-plaintext d-none"></p>
          </div>

          <!-- Start -->
          <div class="mb-3">
            <label class="form-label">Start Date & Time</label>
            <input type="datetime-local" id="event_start" class="form-control" required>
            <p id="event_start_text" class="form-control-plaintext d-none"></p>
          </div>

          <!-- End -->
          <div class="mb-3">
            <label class="form-label">End Date & Time</label>
            <input type="datetime-local" id="event_end" class="form-control" required>
            <p id="event_end_text" class="form-control-plaintext d-none"></p>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" id="deleteEvent" class="btn btn-danger d-none">Delete</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" id="saveEvent" class="btn btn-primary">Save</button>
      </div>
    </div>
  </div>
</div>



<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.10.2/fullcalendar.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    $(document).ready(function () {
        var SITEURL = "{{ url('/') }}";
        var userRole = "{{ Auth::user()->role }}"; // Role from backend
        var allowEdit = (userRole !== 'teacher' && userRole !== 'student');

        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });

        var calendar = $('#full_calendar_events').fullCalendar({
            header: {
                left: 'prev,next today',
                center: 'title',
                right: 'month,agendaWeek,agendaDay'
            },
            height: {{ ($editable == 'true') ? 500 : "parent" }},
            defaultView: 'month',
            editable: allowEdit,
            eventLimit: true,
            events: SITEURL + '/calendar-event',
            displayEventTime: true,
            selectable: allowEdit,
            selectHelper: allowEdit,

            // Select time slot to create event
            select: function (start, end) {
                if (!allowEdit) return;

                $('#eventForm')[0].reset();
                $('#event_id').val('');
                $('#eventModalLabel').text("Add Event");
                $('#deleteEvent').addClass('d-none');
                $('#saveEvent').removeClass('d-none');

                $('#event_name, #event_start, #event_end').removeClass('d-none').prop('readonly', false);
                $('#event_name_text, #event_start_text, #event_end_text').addClass('d-none').text('');

                $('#event_start').val(moment(start).format("YYYY-MM-DDTHH:mm"));
                $('#event_end').val(moment(end).format("YYYY-MM-DDTHH:mm"));

                new bootstrap.Modal(document.getElementById('eventModal')).show();
            },

            // Click existing event
            eventClick: function (event) {
                $('#eventForm')[0].reset();
                $('#event_id').val(event.id);

                let startFormatted = moment(event.start).format("MMMM D, YYYY h:mm A");
                let endFormatted = moment(event.end).format("MMMM D, YYYY h:mm A");

                if (!allowEdit) {
                    // View-only for teacher/student
                    $('#eventModalLabel').text("View Event");

                    $('#event_name').addClass('d-none');
                    $('#event_start').addClass('d-none');
                    $('#event_end').addClass('d-none');

                    $('#event_name_text').removeClass('d-none').text(event.title);
                    $('#event_start_text').removeClass('d-none').text(startFormatted);
                    $('#event_end_text').removeClass('d-none').text(endFormatted);

                    $('#deleteEvent').addClass('d-none');
                    $('#saveEvent').addClass('d-none');
                } else {
                    // Editable for admin
                    $('#eventModalLabel').text("Edit Event");

                    $('#event_name').removeClass('d-none').val(event.title).prop('readonly', false);
                    $('#event_start').removeClass('d-none').val(moment(event.start).format("YYYY-MM-DDTHH:mm")).prop('readonly', false);
                    $('#event_end').removeClass('d-none').val(moment(event.end).format("YYYY-MM-DDTHH:mm")).prop('readonly', false);

                    $('#event_name_text, #event_start_text, #event_end_text').addClass('d-none').text('');

                    $('#deleteEvent').removeClass('d-none');
                    $('#saveEvent').removeClass('d-none');
                }

                new bootstrap.Modal(document.getElementById('eventModal')).show();
            }
        });

        // Save event
        $('#saveEvent').click(function () {
            var id = $('#event_id').val();
            var title = $('#event_name').val();
            var start = $('#event_start').val();
            var end = $('#event_end').val();

            if (title && start && end) {
                var type = id ? 'edit' : 'create';

                $.ajax({
                    url: SITEURL + "/calendar-crud-ajax",
                    data: { id, title, start, end, type },
                    type: "POST",
                    success: function (data) {
                        if (id) {
                            displayMessage("Event updated.");
                            calendar.fullCalendar('refetchEvents');
                        } else {
                            displayMessage("Event created.");
                            calendar.fullCalendar('renderEvent', {
                                id: data.id,
                                title: title,
                                start: start,
                                end: end
                            }, true);
                        }

                        calendar.fullCalendar('unselect');
                        bootstrap.Modal.getInstance(document.getElementById('eventModal')).hide();
                        resetModal();
                    }
                });
            }
        });

        // Delete event
        $('#deleteEvent').click(function () {
            var id = $('#event_id').val();
            if (id && confirm("Are you sure to delete this event?")) {
                $.ajax({
                    type: "POST",
                    url: SITEURL + '/calendar-crud-ajax',
                    data: { id: id, type: 'delete' },
                    success: function () {
                        calendar.fullCalendar('removeEvents', id);
                        displayMessage("Event removed.");
                        bootstrap.Modal.getInstance(document.getElementById('eventModal')).hide();
                        resetModal();
                    }
                });
            }
        });

        // Reset form
        function resetModal() {
            $('#eventForm')[0].reset();
            $('#event_id').val('');

            $('#event_name, #event_start, #event_end').removeClass('d-none').prop('readonly', false);
            $('#event_name_text, #event_start_text, #event_end_text').addClass('d-none').text('');

            $('#deleteEvent').addClass('d-none');
            $('#saveEvent').removeClass('d-none');
            $('#eventModalLabel').text("Add Event");
        }
    });

    function displayMessage(message) {
        toastr.success(message, 'Event');
    }
</script>

