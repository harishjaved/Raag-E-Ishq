<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Your QR Entry Passes — Raag-E-Ishq</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #231715; background-color: #FAF6F0; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background-color: #3B0A14; color: #FAF6F0; padding: 24px; border-radius: 10px; border: 1px solid #D4AF37; text-align: center;">
        <div style="font-size: 11px; letter-spacing: 2px; text-transform: uppercase; color: #E5C158; margin-bottom: 6px;">Joygivers Presents</div>
        <img src="{{ asset('images/raag-e-ishq-logo.png') }}" alt="Raag-E-Ishq" width="240" height="56" style="display: block; margin: 0 auto 6px; height: 46px; width: auto; max-width: 100%;" />
        <div style="font-size: 11px; letter-spacing: 2.5px; text-transform: uppercase; color: #E5C158; font-weight: 600; margin-bottom: 8px;">Music for Education</div>
        <p style="margin: 0; font-size: 14px; font-weight: 600; color: #E8DFD3;">Live Band &amp; Acoustic Orchestra &bull; 17 January 2027, 7:00 PM &bull; Chavara Hall, Kochi</p>
    </div>

    <div style="background-color: #ffffff; border: 1px solid #E3D8C8; border-radius: 10px; padding: 24px; margin-top: 16px;">
        <p>Dear {{ $booking->contact->full_name }},</p>
        <p>Thank you for supporting <strong>Raag-E-Ishq</strong> in aid of supporting education. Your payment has been verified and your individual QR Entry Passes are ready!</p>

        <table style="width: 100%; border-collapse: collapse; margin: 20px 0; background: #FAF6F0; border-radius: 8px; border: 1px solid #EBE0D0;">
            <tr>
                <td style="padding: 10px 12px; border-bottom: 1px solid #EBE0D0;"><strong>Booking Reference:</strong></td>
                <td style="padding: 10px 12px; border-bottom: 1px solid #EBE0D0; font-family: monospace; font-weight: bold; color: #3B0A14;">{{ $booking->booking_reference }}</td>
            </tr>
            <tr>
                <td style="padding: 10px 12px; border-bottom: 1px solid #EBE0D0;"><strong>Venue:</strong></td>
                <td style="padding: 10px 12px; border-bottom: 1px solid #EBE0D0;">Chavara Hall, Near South Railway Station, Kochi</td>
            </tr>
            <tr>
                <td style="padding: 10px 12px; border-bottom: 1px solid #EBE0D0;"><strong>Timings:</strong></td>
                <td style="padding: 10px 12px; border-bottom: 1px solid #EBE0D0;">Gates open 6:15 PM &bull; Concert 7:00 PM Onwards</td>
            </tr>
            <tr>
                <td style="padding: 10px 12px;"><strong>Admissions:</strong></td>
                <td style="padding: 10px 12px;">
                    {{ $booking->tickets->count() }} Seat(s) (Admit 1 per QR Entry Pass)
                    @php
                        $seatList = $booking->tickets->pluck('seat_code')->filter()->values()->all();
                    @endphp
                    @if (!empty($seatList))
                        <br><span style="font-family: monospace; font-weight: bold; color: #3B0A14;">Seats: {{ implode(', ', $seatList) }}</span>
                    @endif
                </td>
            </tr>
        </table>

        <div style="text-align: center; margin: 28px 0;">
            <a href="{{ $passUrl ?? route('booking.confirmed', ['reference' => $booking->booking_reference]) }}"
               style="background-color: #D4AF37; color: #231715; font-weight: bold; text-decoration: none; padding: 12px 24px; border-radius: 8px; display: inline-block;">
                View &amp; Download QR Entry Passes &rarr;
            </a>
        </div>

        <p style="font-size: 13px; color: #5A4640;">
            <strong>Gate Instructions:</strong> Present each unique QR Entry Pass at Chavara Hall gate check-in. Your assigned seat number is printed on each pass.
        </p>
    </div>

    <div style="padding: 16px 0; font-size: 12px; color: #5A4640; text-align: center;">
        <p style="margin: 0;">Joygivers Charitable Initiative &bull; WhatsApp Support: +91 98951 26810 &bull; Joygivers2022@gmail.com</p>
    </div>
</body>
</html>
