<?php

namespace App\Services\Weddings\Gallery;

use App\Models\Gallery;
use App\Models\Wedding;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StoreWeddingGalleryService
{
  public function handle(Request $request, Wedding $wedding): Gallery
  {
      $image = $request->file('image'); // uploaded file
      $category = $request->input('category', 'default');

      // Make folder path under public
      $folderPath = public_path("weddings/{$wedding->slug}/gallery");

      // Ensure folder exists
      if (!file_exists($folderPath)) {
          mkdir($folderPath, 0755, true);
      }

      // Generate a unique filename
      $filename = Str::random(20) . '.' . $image->getClientOriginalExtension();

      // Move the file
      $image->move($folderPath, $filename);

      // Save relative path to DB (so you can use asset() in frontend)
      $relativePath = "/weddings/{$wedding->slug}/gallery/{$filename}";

      return Gallery::create([
          'wedding_id' => $wedding->id,
          'name' => $filename,
          'image_path' => $relativePath,
          'category' => $category,
      ]);
  }
}
