<script type="text/javascript">
    function initDateRangePicker(start, end, dateRangeField)
    {
        start = new Date(start);
        start = moment(start);

        end = new Date(end);
        end = moment(end);

        function cb(start, end) {
            dateRangeField.find('input').val(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
            $("input[name='start_date']").val(start.format('Y-MM-DD'));
            $("input[name='end_date']").val(end.format('Y-MM-DD'));
        }

        dateRangeField.daterangepicker({
            startDate: start,
            endDate: end,
            ranges: {
                'Today': [moment(), moment()],
                'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                'This Month': [moment().startOf('month'), moment().endOf('month')],
                'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
            }
        }, cb);

        cb(start, end);
    }
</script>
