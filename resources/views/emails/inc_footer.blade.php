 <!-- Footer Section -->
 <div style="text-align: center; background: #f8f8f8; padding: 20px;">
     <div style="color: #555555; font-size: 0.9em; padding: 10px 0; border: 1px dashed #dddddd; margin-bottom: 15px;">
         Message envoyé depuis
         <a href="{{ env('URL_PROD') }}" style="color: #f42c37; text-decoration: none;">{{ env('URL_PROD') }}</a>
     </div>
 </div>

 <!-- Bottom Footer -->
 <div style="background: #f42c37; color: #ffffff; text-align: center; padding: 15px;">
     <p style="margin: 0; font-size: 0.9em;">&copy; {{ date('Y') }}
         <a href="{{ env('URL_PROD') }}" style="color: #ffffff; font-weight: bold; text-decoration: none;">Eshop Commerce</a>.

         Conception et réalisation :
         <a href="http://www.eshop.com" target="_blank"
             style="color: #ffffff; font-weight: bold; text-decoration: none;">Eshop Commerce</a>.
     </p>
 </div>

 </div>

 </body>

 </html>
