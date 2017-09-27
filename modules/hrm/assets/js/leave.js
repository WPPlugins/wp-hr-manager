/* jshint devel:true */
/* global wpHr */
/* global wp */

;(function($) {
    'use strict';

    var Leave = {

        initialize: function() {
            var self = this;

            $( '.wphr-hr-leave-policy' ).on( 'click', 'a#wphr-leave-policy-new', self, this.policy.create );
            $( '.wphr-hr-leave-policy' ).on( 'click', 'a.link, span.edit a', self, this.policy.edit );
            $( '.wphr-hr-leave-policy' ).on( 'click', 'a.submitdelete', self, this.policy.remove );
            $( 'body' ).on( 'change', '#wphr-hr-leave-req-from-date, #wphr-hr-leave-req-to-date', self, this.leave.requestDates );
            $( 'body' ).on( 'change', '#wphr-hr-leave-req-employee-id', self, this.leave.setPolicy );
            $( 'body' ).on( 'change', '#wphr-hr-leave-req-leave-policy', self, this.leave.setAvailableDays );
            $( '.hrm-dashboard' ).on( 'click', '.wphr-hr-new-leave-request-wrap a#wphr-hr-new-leave-req', this.leave.takeLeave );
            $( '.wphr-employee-single' ).on('submit', 'form#wphr-hr-empl-leave-history', this.leave.showHistory );
            $( '.entitlement-list-table' ).on( 'click', 'a.submitdelete', self, this.entitlement.remove );

            //Holiday
            $( '.wphr-hr-holiday-wrap' ).on( 'click', 'a#wphr-hr-new-holiday', self, this.holiday.create );
            $( '.wphr-hr-holiday-wrap' ).on( 'click', '.wphr-hr-holiday-edit', self, this.holiday.edit );
            $( '.wphr-hr-holiday-wrap' ).on( 'click', '.wphr-hr-holiday-delete', self, this.holiday.remove );
            $( 'body' ).on( 'change', '.wphr-hr-holiday-date-range', self, this.holiday.checkRange );

            // ICal calendar import
            $( '.wphr-hr-holiday-wrap' ).on( 'click', '#wphr-hr-import-ical', self, this.importICalInit );
            $( '.wphr-hr-holiday-wrap' ).on( 'change', '#wphr-ical-input', self, this.uploadICal );

            $( '.wphr-hr-leave-requests' ).on( 'click', '.wphr-hr-leave-reject-btn', self, this.leave.reject );

            this.initDateField();
        },

        initToggleCheckbox: function() {
            var lastClicked = false;
            // check all checkboxes
            $('tbody').children().children('.check-column').find(':checkbox').click( function(e) {
                if ( 'undefined' == e.shiftKey ) { return true; }
                if ( e.shiftKey ) {
                    if ( ! lastClicked ) {
                        return true;
                    }

                    checks  = $( lastClicked ).closest( 'form' ).find( ':checkbox' ).filter( ':visible:enabled' );
                    first   = checks.index( lastClicked );
                    last    = checks.index( this );
                    checked = $(this).prop('checked');

                    if ( 0 < first && 0 < last && first != last ) {
                        sliced = ( last > first ) ? checks.slice( first, last ) : checks.slice( last, first );
                        sliced.prop( 'checked', function() {
                            if ( $(this).closest('tr').is(':visible') )
                                return checked;

                            return false;
                        });
                    }
                }

                lastClicked = this;

                // toggle "check all" checkboxes
                var unchecked = $(this).closest('tbody').find(':checkbox').filter(':visible:enabled').not(':checked');
                $(this).closest('table').children('thead, tfoot').find(':checkbox').prop('checked', function() {
                    return ( 0 === unchecked.length );
                });

                return true;
            });

            $('thead, tfoot').find('.check-column :checkbox').on( 'click.wp-toggle-checkboxes', function( event ) {
                var $this          = $(this),
                    $table         = $this.closest( 'table' ),
                    controlChecked = $this.prop('checked'),
                    toggle         = event.shiftKey || $this.data('wp-toggle');

                $table.children( 'tbody' ).filter(':visible')
                    .children().children('.check-column').find(':checkbox')
                    .prop('checked', function() {
                        if ( $(this).is(':hidden,:disabled') ) {
                            return false;
                        }

                        if ( toggle ) {
                            return ! $(this).prop( 'checked' );
                        } else if ( controlChecked ) {
                            return true;
                        }

                        return false;
                    });

                $table.children('thead,  tfoot').filter(':visible')
                    .children().children('.check-column').find(':checkbox')
                    .prop('checked', function() {
                        if ( toggle ) {
                            return false;
                        } else if ( controlChecked ) {
                            return true;
                        }

                        return false;
                    });
            });
        },

        initDateField: function() {
            $( '.wphr-leave-date-field' ).datepicker({
                dateFormat: 'yy-mm-dd',
                changeMonth: true,
                changeYear: true
            });

            $( ".wphr-leave-date-picker-from" ).datepicker({
                dateFormat: 'yy-mm-dd',
                changeYear: true,
                changeMonth: true,
                numberOfMonths: 1,
                onClose: function( selectedDate ) {
                    $( ".wphr-leave-date-picker-to" ).datepicker( "option", "minDate", selectedDate );
                }
            });

            $( ".wphr-leave-date-picker-to" ).datepicker({
                dateFormat: 'yy-mm-dd',
                changeMonth: true,
                changeYear: true,
                numberOfMonths: 1,
                onClose: function( selectedDate ) {
                    $( ".wphr-leave-date-picker-from" ).datepicker( "option", "maxDate", selectedDate );
                }
            });
        },

        holiday: {
            checkRange: function() {
                var self = $('input[name="range"]');

                if ( self.is(':checked') ) {
                    $('input[name="end_date"]').closest('.row').show();
                } else {
                    $('input[name="end_date"]').closest('.row').hide();
                }
            },

            create: function(e) {
                e.preventDefault();

                $.wphrPopup({
                    title: wpHr.popup.holiday,
                    button: wpHr.popup.holiday_create,
                    id: 'wphr-hr-holiday-create-popup',
                    content: wphr.template('wphr-hr-holiday-js-tmp')({ data: null }).trim(),
                    extraClass: 'smaller',
                    onReady: function() {
                        Leave.initDateField();
                        Leave.holiday.checkRange();
                        Leave.initToggleCheckbox();
                    },
                    onSubmit: function(modal) {
                        e.data.holiday.submit.call(this, modal);
                    }
                }); //popup
            },

            edit: function(e) {
                e.preventDefault();
                var self = $(this);
                $.wphrPopup({
                    title: wpHr.popup.holiday,
                    button: wpHr.popup.holiday_update,
                    id: 'wphr-hr-holiday-create-popup',
                    content: wphr.template('wphr-hr-holiday-js-tmp')({ data: null }).trim(),
                    extraClass: 'smaller',
                    onReady: function() {
                        Leave.initDateField();
                        Leave.holiday.checkRange();
                        var modal = this;
                        $( 'header', modal).after( $('<div class="loader"></div>').show() );

                        wp.ajax.send( 'wphr-hr-get-holiday', {
                            data: {
                                id: self.data('id'),
                                _wpnonce: wpHr.nonce
                            },
                            success: function(response) {
                                $( '.loader', modal).remove();
                                var holiday = response.holiday;

                                $( '#wphr-hr-holiday-title', modal ).val( holiday.title );
                                $( '#wphr-hr-holiday-start', modal ).val( holiday.start );
                                $( '#wphr-hr-holiday-end', modal ).val( holiday.end );
                                $( '#wphr-hr-holiday-id', modal ).val( holiday.id );
                                $( '#wphr-hr-holiday-description', modal ).val( holiday.description );
                                $( '#wphr-hr-holiday-action', modal ).val( 'wphr_hr_holiday_create' );

                                var date1 = new Date( holiday.start );
                                var date2 = new Date( holiday.end );
                                var timeDiff = Math.abs( date2.getTime() - date1.getTime() );
                                var diffDays = Math.ceil( timeDiff / ( 1000 * 3600 * 24 ) );

                                if ( diffDays > 0 ) {
                                    $( '#wphr-hr-holiday-range' ).attr( 'checked', 'checked' );
                                    $( '#wphr-hr-holiday-range' ).trigger( 'change' );
                                };
                            }
                        });
                    },
                    onSubmit: function(modal) {
                        e.data.holiday.submit.call(this, modal);
                    }
                }); //popup
            },

            /**
             * Remove holiday
             *
             * @param  {event}
             */
            remove: function(e) {
                e.preventDefault();

                var self = $(this);

                if ( confirm( wpHr.delConfirmHoliday ) ) {
                    wp.ajax.send( 'wphr-hr-holiday-delete', {
                        data: {
                            '_wpnonce': wpHr.nonce,
                            id: self.data( 'id' )
                        },
                        success: function() {
                            self.closest('tr').fadeOut( 'fast', function() {
                                $(this).remove();
                            });
                        },
                        error: function(response) {
                            alert( response );
                        }
                    });
                }
            },

            submit: function(modal) {
                wp.ajax.send( {
                    data: this.serializeObject(),
                    success: function() {
                        modal.closeModal();

                        $( '.list-table-wrap' ).load( window.location.href + ' .list-wrap-inner', function() {
                            Leave.initDateField();
                            Leave.initToggleCheckbox();
                        } );
                    },
                    error: function(error) {
                        modal.enableButton();
                        modal.showError( error );
                    }
                });
            },
        },

        policy: {
            periodField: function() {
                if (3 == $('.wphr-hr-leave-period').val()) {
                    $('.hide-if-manual').hide();
                }

                $('.wphr-hr-leave-period').on( 'change', function() {
                    var type = $(this).val();

                    if ( type == 2 ) {
                        $('.showifschedule').slideDown();
                    } else {
                        $('.showifschedule').slideUp();
                    };

                    if (3 != type) {
                        $('.hide-if-manual').slideDown();
                    } else {
                        $('.hide-if-manual').slideUp();
                    }
                });
            },

            submit: function(modal) {
                wp.ajax.send( {
                    data: this.serializeObject(),
                    success: function() {
                        modal.closeModal();
                        $( '.list-table-wrap' ).load( window.location.href + ' .list-wrap-inner', function() {
                            Leave.initToggleCheckbox();
                        } );
                    },
                    error: function(error) {
                        modal.enableButton();
                        alert( error );
                    }
                });
            },

            create: function(e) {
                e.preventDefault();

                $.wphrPopup({
                    title: wpHr.popup.policy,
                    button: wpHr.popup.policy_create,
                    id: 'wphr-hr-leave-policy-create-popup',
                    content: wp.template('wphr-leave-policy')({ data: null }).trim(),
                    extraClass: 'smaller',
                    onReady: function() {
                        Leave.initDateField();
                        $('.wphr-color-picker').wpColorPicker().wpColorPicker( 'color', '#fafafa' );
                        Leave.policy.periodField();
                    },
                    onSubmit: function(modal) {
                        e.data.policy.submit.call(this, modal);
                    }
                }); //popup
            },

            edit: function(e) {
                e.preventDefault();

                var self = $(this),
                    data = self.closest('tr').data('json');

                $.wphrPopup({
                    title: wpHr.popup.policy,
                    button: wpHr.popup.update_status,
                    id: 'wphr-hr-leave-policy-edit-popup',
                    content: wphr.template('wphr-leave-policy')(data).trim(),
                    extraClass: 'smaller',
                    onReady: function() {
                        var modal = this;
                        Leave.initDateField();
                        $('.wphr-color-picker').wpColorPicker();

                        $( 'div.row[data-selected]', modal ).each(function() {
                            var self = $(this),
                                selected = self.data('selected');

                            if ( selected !== '' ) {
                                self.find( 'select' ).val( selected );
                            }
                        });

                        $( 'div.row[data-checked]', modal ).each(function( key, val ) {
                            var self = $(this),
                                checked = self.data('checked');

                            if ( checked !== '' ) {
                                self.find( 'input[value="'+checked+'"]' ).attr( 'checked', 'checked' );
                            }
                        });

                        Leave.policy.periodField();
                        $('.wphr-hr-leave-period').trigger('change');
                    },
                    onSubmit: function(modal) {
                        e.data.policy.submit.call(this, modal);
                    }
                }); //popup
            },

            remove: function(e) {
                e.preventDefault();

                var self = $(this);

                if ( confirm( wpHr.delConfirmPolicy ) ) {
                    wp.ajax.send( 'wphr-hr-leave-policy-delete', {
                        data: {
                            '_wpnonce': wpHr.nonce,
                            id: self.data( 'id' )
                        },
                        success: function() {
                            self.closest('tr').fadeOut( 'fast', function() {
                                $(this).remove();
                            });
                        },
                        error: function(response) {
                            alert( response );
                        }
                    });
                }
            },
        },

        entitlement: {
            remove: function(e) {
                e.preventDefault();

                var self = $(this);

                if ( confirm( wpHr.delConfirmEntitlement ) ) {
                    wp.ajax.send( 'wphr-hr-leave-entitlement-delete', {
                        data: {
                            '_wpnonce': wpHr.nonce,
                            id: self.data( 'id' ),
                            user_id: self.data( 'user_id' ),
                            policy_id: self.data( 'policy_id' ),
                        },
                        success: function() {
                            self.closest('tr').fadeOut( 'fast', function() {
                                $(this).remove();
                            });
                        },
                        error: function(response) {
                            alert( response );
                        }
                    });
                }
            }
        },

        leave: {
            takeLeave: function(e) {
                e.preventDefault();

                $.wphrPopup({
                    title: wpHr.popup.new_leave_req,
                    button: wpHr.popup.take_leave,
                    id: 'wphr-hr-new-leave-req-popup',
                    content: wp.template( 'wphr-new-leave-req' )().trim(),
                    extraClass: 'smaller',
                    onReady: function() {
                        Leave.initDateField();
                    },
                    onSubmit: function(modal) {
                        $( 'button[type=submit]', '.wphr-modal' ).attr( 'disabled', 'disabled' );

                        wp.ajax.send( {
                            data: this.serialize(),
                            success: function(res) {
                                modal.enableButton();
                                alert( res );
                                modal.closeModal();
                            },
                            error: function(error) {
                                modal.enableButton();
                                modal.showError( error );
                            }
                        });
                    }
                });
            },

            requestDates: function() {
                var from = $('#wphr-hr-leave-req-from-date').val(),
                    to = $('#wphr-hr-leave-req-to-date').val(),
                    submit = $(this).closest('form').find('input[type=submit]'),
                    user_id = parseInt( $( '#wphr-hr-leave-req-employee-id').val() ),
                    type = $('#wphr-hr-leave-req-leave-policy').val();

                if ( from !== '' && to !== '' ) {

                    wp.ajax.send( 'wphr-hr-leave-request-req-date', {
                        data: {
                            '_wpnonce': wpHr.nonce,
                            from: from,
                            to: to,
                            employee_id: user_id,
                            type : type
                        },
                        success: function(resp) {
                            var html = wp.template('wphr-leave-days')(resp.print);

                            $('div.wphr-hr-leave-req-show-days').html( html );

                            if ( parseInt( resp.leave_count ) <= 0 ) {
                                submit.prop('disabled', true);
                            } else {
                                submit.prop('disabled', false);
                            }

                        },
                        error: function(response) {
                            $('div.wphr-hr-leave-req-show-days').empty();
                            submit.attr( 'disabled', 'disable' );
                            if ( typeof response != 'undefined' ) {
                                alert( response );
                            }
                        }
                    });
                }
            },

            setPolicy: function() {
                Leave.leave.resetDateRange();
                var self = $(this),
                    leaveWrap = $('div.wphr-hr-leave-reqs-wrap'),
                    leavetypewrap = leaveWrap.find('.wphr-hr-leave-type-wrapper')

                leavetypewrap.html('');

                if ( self.val() == 0 ) {
                    return;
                };

                wp.ajax.send( 'wphr-hr-leave-employee-assign-policies', {
                    data: {
                        '_wpnonce'  : wpHr.nonce,
                        employee_id : self.val()
                    },
                    success: function(resp) {
                        leavetypewrap.html( resp ).hide().fadeIn();
                        leaveWrap.find( 'input[type="text"], textarea').removeAttr('disabled');
                    },
                    error: function(resp) {
                        leavetypewrap.html( wpHr.empty_entitlement_text ).hide().fadeIn();
                        // alert( resp );
                    }
                } );
            },

            setAvailableDays: function() {
                Leave.leave.resetDateRange();
                var self = $(this);

                wp.ajax.send( 'wphr-hr-leave-policies-availablity', {
                    data: {
                        '_wpnonce'  : wpHr.nonce,
                        employee_id : $('#wphr-hr-leave-req-employee-id').val(),
                        policy_id   : self.val()
                    },
                    success: function(resp) {
                        self.closest('div.row').find('span.description').remove();
                        $(resp).insertAfter(self);
                    },
                    error: function(resp) {
                        alert( resp );
                    }
                } );
            },

            resetDateRange: function() {
                $('#wphr-hr-leave-req-from-date').val('');
                $('#wphr-hr-leave-req-to-date').val('');
                $('div.wphr-hr-leave-req-show-days').html('');
            },

            showHistory: function(e) {
                e.preventDefault();

                var form = $(this);

                wp.ajax.send( 'wphr-hr-empl-leave-history', {
                    data: form.serializeObject(),
                    success: function(resp) {
                        $('table#wphr-hr-empl-leave-history tbody').html(resp);
                    }
                } );
            },

            pageReload: function() {
                $( '.wphr-hr-leave-requests' ).load( window.location.href + ' .wphr-hr-leave-requests-inner' );
            },


            reject: function(e) {
                e.preventDefault();

                var self = $(this),
                data = {
                    id : self.data('id')
                }

                $.wphrPopup({
                    title: wpHr.popup.leave_reject,
                    button: wpHr.popup.update_status,
                    id: 'wphr-hr-leave-reject-popup',
                    content: wphr.template('wphr-hr-leave-reject-js-tmp')(data).trim(),
                    extraClass: 'smaller',
                    onSubmit: function(modal) {
                        wp.ajax.send( {
                            data: this.serialize()+'&_wpnonce='+wpHr.nonce,
                            success: function(res) {
                                Leave.leave.pageReload();
                                modal.closeModal();
                                //location.reload();
                            },
                            error: function(error) {
                                modal.showError( error );
                            }
                        });
                    }
                }); //popup
            }
        },

        importICalInit: function ( e ) {
            e.preventDefault();
            $( 'body #wphr-ical-input' ).trigger( 'click' );
        },

        uploadICal: function ( e ) {
            e.preventDefault();

            var icsFile = e.target.files[0],
                data = new FormData(),
                form = $(this).parents('form');

            data.append( 'ics', icsFile );
            data.append( 'action', 'wphr-hr-import-ical' );
            data.append( '_wpnonce', wpHr.nonce );

            wp.ajax.send( {
                data: data,
                cache: false,
                processData: false,
                contentType: false,
                success: function() {
                    $( '.list-table-wrap' ).load( window.location.href + ' .list-wrap-inner', function() {
                        Leave.initDateField();
                    } );

                    form[0].reset();
                },
                error: function(error) {
                    form[0].reset();
                    alert( error );
                }
            });
        }
    };

    $(function() {
        Leave.initialize();
    });

})(jQuery);
