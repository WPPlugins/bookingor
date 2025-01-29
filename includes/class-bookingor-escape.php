<?php



function bookingor__trans($text) {
  // Sanitize the text input
  
  $escap = "esc_html_e";

  // Translate the text using __
  $translated_text = $escap($text, 'bookingor');

  // Return the translated text
  return $translated_text;
}

