<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8" />
    <title>New Contact Message</title>
  </head>
  <body
    style="
      font-family: Arial, sans-serif;
      line-height: 1.6;
      background: #f8f8f8;
      padding: 30px;
    "
  >
    <table width="100%" cellspacing="0" cellpadding="0">
      <tr>
        <td>
          <table
            width="600"
            cellspacing="0"
            cellpadding="0"
            style="background: #ffffff; padding: 30px; border-radius: 8px"
          >
            <!-- Logo -->
            <tr>
              <td style="padding-bottom: 20px">
                <img
                  src="{{ config('app.url') . '/storage/assets/images/logo.png' }}"
                  alt="Logo"
                  style="height: 60px"
                />
              </td>
            </tr>

            <!-- Intro -->
            <tr>
              <td style="padding-bottom: 20px">
                <h2 style="margin: 0 0 10px 0; font-size: 22px">
                  New Contact Form Submission
                </h2>
                <p style="margin: 0; color: #777; font-size: 14px">
                  You have received a new message from the contact form on your
                  website. The details are listed below:
                </p>
              </td>
            </tr>

            <!-- Main Data Table -->
            <tr>
              <td>
                <table
                  cellspacing="0"
                  cellpadding="6"
                  width="100%"
                  style="border-collapse: collapse; font-size: 14px"
                >
                  <tr>
                    <td width="120" style="vertical-align: top;"><strong>Name:</strong></td>
                    <td>{{ $data['name'] }}</td>
                  </tr>

                  <tr>
                    <td><strong>Email:</strong></td>
                    <td>
                      <a href="mailto:{{ $data['email'] }}" style="color: black; text-decoration:none;">
                        {{ $data['email'] }}
                      </a>
                    </td>
                  </tr>

                  @if(!empty($data['phone']))
                  <tr>
                    <td><strong>Phone:</strong></td>
                    <td>
                      <a href="tel:{{ $data['phone'] }}" style="color: black; text-decoration:none;">
                        {{ $data['phone'] }}
                      </a>
                    </td>
                  </tr>
                  @endif

                  <tr>
                    <td><strong>Company:</strong></td>
                    <td>{{ $data['company'] }}</td>
                  </tr>

                  <tr>
                    <td><strong>Position:</strong></td>
                    <td>{{ $data['position'] }}</td>
                  </tr>

                  <tr>
                    <td><strong>Interest:</strong></td>
                    <td>{{ $data['interest'] }}</td>
                  </tr>

                  <tr>
                    <td><strong>Topic:</strong></td>
                    <td>{{ $data['topic_name'] }}</td>
                  </tr>

                  <tr>
                    <td><strong>Project Name:</strong></td>
                    <td>{{ $data['project_name'] }}</td>
                  </tr>

                  <tr>
                    <td valign="top" style="vertical-align: top;"><strong>Message:</strong></td>
                    <td>{!! nl2br(e($data['message'])) !!}</td>
                  </tr>
                </table>
              </td>
            </tr>

            <!-- Footer -->
            <tr>
              <td
                style="
                  padding-top: 30px;
                  font-size: 12px;
                  color: #949494;
                "
              >
                This email was sent automatically by {{ config('app.name') }}. Please do not reply directly to this email.
              </td>
            </tr>
          </table>
        </td>
      </tr>
    </table>
  </body>
</html>
