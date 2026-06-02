MOMPTS WEBSITE — UPLOAD INSTRUCTIONS FOR INFOMANIAK
=====================================================

FILES IN THIS PACKAGE
---------------------
index.html          — Main landing page
style.css           — All styles
main.js             — All JavaScript
subscribe.php       — Form handler (saves emails, sends notification)
thank-you.html      — Page shown after someone signs up

YOU ALSO NEED TO UPLOAD (not included — you provide these):
  mompts-starter-guide.pdf   — Your free guide PDF (rename it exactly this)


STEP-BY-STEP UPLOAD ON INFOMANIAK
----------------------------------
1. Log in to manager.infomaniak.com
2. Go to Web & Domains → Your hosting → Login to the WebFTP
3. Navigate into the folder for mompts.com
   (if mompts.com is not set up yet, click "Add site" first in your hosting panel)
4. Upload ALL of the following into the same root folder:
     index.html
     style.css
     main.js
     subscribe.php
     thank-you.html
     mompts-starter-guide.pdf     ← your PDF, renamed exactly this
5. Done. Visit mompts.com to verify it works.


HOW THE FORMS WORK
-------------------
When someone fills in their name and email:
  → subscribe.php saves their details to subscribers.csv on your server
  → You receive an email notification at ai.mompts@gmail.com
  → The visitor is redirected to thank-you.html
  → They click the download button to get the PDF

subscribers.csv is created automatically after the first sign-up.
Download it anytime via WebFTP to see all your subscribers.
It opens in Excel or Google Sheets.


IMPORTANT NOTES
----------------
• The PDF filename must be exactly:  mompts-starter-guide.pdf
  (lowercase, hyphens, no spaces)

• The notification email goes to:  ai.mompts@gmail.com
  To change this, open subscribe.php and edit line 9:
    $notification_email = 'ai.mompts@gmail.com';

• If the form does not send emails, it is likely a PHP mail() server setting.
  Contact Infomaniak support and ask them to confirm PHP mail() is enabled
  for your hosting plan. Alternatively they can set up SMTP — let us know
  and we can update subscribe.php to use SMTP instead.

• The subscribers.csv file should NOT be publicly accessible.
  Add a file called .htaccess to your root folder with this content:
    <Files "subscribers.csv">
      Order Allow,Deny
      Deny from all
    </Files>


FONTS
------
The site loads Playfair Display and Nunito from Google Fonts.
This requires an internet connection. The fonts load automatically
with no action needed from you.


SUPPORT
--------
ai.mompts@gmail.com
mompts.com
