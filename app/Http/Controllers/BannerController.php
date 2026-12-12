<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BannerController extends Controller
{
    /**
     * Muestra la lista de banners con tablas nativas
     */
    public function index(Request $request)
    {
        $query = Banner::query();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('id', $search)
                  ->orWhere('title', 'like', "%{$search}%")
                  ->orWhere('badge', 'like', "%{$search}%");
            });
        }

        $sliders = $query->orderBy('sort_order', 'asc')
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.slider.show-slider', compact('sliders'));
    }

    /**
     * Alias del método index para compatibilidad con rutas existentes
     */
    public function show(Request $request)
    {
        return $this->index($request);
    }

    /**
     * Muestra un banner específico
     */
    public function view($id)
    {
        $slider = Banner::findOrFail($id);

        return view('admin.slider.view-slider', compact('slider'));
    }

    /**
     * Crea un nuevo banner (por defecto de un solo medio: imagen, texto, video o YouTube).
     */
    public function store(Request $request)
    {
        $layout = $request->input('layout', 'single');

        if ($layout === 'dual') {
            return $this->storeDual($request);
        }

        $mediaType = $request->input('media_type', 'image');

        $rules = [
            'media_type' => 'required|in:image,text,video,youtube',
            'title'      => $mediaType === 'text' ? 'required|string|max:255' : 'nullable|string|max:255',
            'subtitle'   => 'nullable|string|max:2000',
            'badge'      => 'nullable|string|max:80',
            'cta_text'   => 'nullable|string|max:80',
            'cta_url'    => 'nullable|string|max:500',
            'theme'      => 'nullable|in:emerald,gold,slate,sky',
            'sort_order' => 'nullable|integer|min:-999|max:9999',
        ];

        $messages = [
            'media_type.required' => 'Debe elegir el tipo de medio del slide.',
            'media_type.in'       => 'El tipo de medio debe ser imagen, texto, video o YouTube.',
            'title.required'      => 'Para un slide de texto debe ingresar un título.',
        ];

        if ($mediaType === 'image') {
            $rules['media_image'] = 'required|image|mimes:jpeg,png,jpg,gif,webp|max:20480';
            $messages['media_image.required'] = 'Debe seleccionar una imagen para el slide.';
        } elseif ($mediaType === 'video') {
            $rules['media_video'] = 'required|mimes:mp4,webm,mov,ogg|max:51200';
            $messages['media_video.required'] = 'Debe seleccionar un video para el slide.';
        } elseif ($mediaType === 'youtube') {
            $rules['media_youtube'] = 'required|url|max:500';
            $messages['media_youtube.required'] = 'Debe ingresar un enlace de YouTube válido.';
            $messages['media_youtube.url'] = 'El enlace de YouTube no tiene un formato válido.';
        }

        $request->validate($rules, $messages);

        try {
            $slider = new Banner();
            $slider->layout     = 'single';
            $slider->media_type = $mediaType;
            $slider->title      = $request->input('title');
            $slider->subtitle   = $request->input('subtitle');
            $slider->badge      = $request->input('badge');
            $slider->cta_text   = $request->input('cta_text');
            $slider->cta_url    = $request->input('cta_url');
            $slider->theme      = $request->input('theme', 'emerald');
            $slider->sort_order = (int) $request->input('sort_order', 0);

            if ($mediaType === 'image' && $request->hasFile('media_image')) {
                $slider->media = $this->moveSliderFile($request->file('media_image'), 'slider_img_');
            } elseif ($mediaType === 'video' && $request->hasFile('media_video')) {
                $slider->media = $this->moveSliderFile($request->file('media_video'), 'slider_vid_');
            } elseif ($mediaType === 'youtube') {
                $slider->media = $request->input('media_youtube');
            } else {
                $slider->media = null;
            }

            $slider->active = $request->has('active') ? $request->boolean('active') : true;
            $slider->save();

            return redirect()->back()->with('success', 'El slide del carrusel ha sido creado correctamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['error' => 'Error al crear el slide: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Compatibilidad con creación de slides duales heredados.
     */
    protected function storeDual(Request $request)
    {
        $leftType = $request->input('left_type', 'image');
        $rightType = $request->input('right_type', 'image');

        $rules = [];
        $messages = [];

        if ($leftType === 'image') {
            $rules['image_left'] = 'required|image|mimes:jpeg,png,jpg,gif,webp|max:20480';
            $messages['image_left.required'] = 'Debe seleccionar una imagen para el lado izquierdo.';
        } elseif ($leftType === 'video') {
            $rules['video_left'] = 'required|mimes:mp4,webm,mov,ogg|max:51200';
            $messages['video_left.required'] = 'Debe seleccionar un video para el lado izquierdo.';
        } else {
            $rules['youtube_left'] = 'required|url';
            $messages['youtube_left.required'] = 'Debe ingresar un enlace YouTube para el lado izquierdo.';
        }

        if ($rightType === 'image') {
            $rules['image_right'] = 'required|image|mimes:jpeg,png,jpg,gif,webp|max:20480';
            $messages['image_right.required'] = 'Debe seleccionar una imagen para el lado derecho.';
        } elseif ($rightType === 'video') {
            $rules['video_right'] = 'required|mimes:mp4,webm,mov,ogg|max:51200';
            $messages['video_right.required'] = 'Debe seleccionar un video para el lado derecho.';
        } else {
            $rules['youtube_right'] = 'required|url';
            $messages['youtube_right.required'] = 'Debe ingresar un enlace YouTube para el lado derecho.';
        }

        $request->validate($rules, $messages);

        try {
            $slider = new Banner();
            $slider->layout = 'dual';

            if ($leftType === 'image' && $request->hasFile('image_left')) {
                $slider->image_left = $this->moveSliderFile($request->file('image_left'), 'slider_left_');
            } elseif ($leftType === 'video' && $request->hasFile('video_left')) {
                $slider->image_left = $this->moveSliderFile($request->file('video_left'), 'slider_left_vid_');
            } elseif ($leftType === 'youtube') {
                $slider->image_left = $request->input('youtube_left');
            }

            if ($rightType === 'image' && $request->hasFile('image_right')) {
                $slider->image_right = $this->moveSliderFile($request->file('image_right'), 'slider_right_');
            } elseif ($rightType === 'video' && $request->hasFile('video_right')) {
                $slider->image_right = $this->moveSliderFile($request->file('video_right'), 'slider_right_vid_');
            } elseif ($rightType === 'youtube') {
                $slider->image_right = $request->input('youtube_right');
            }

            $slider->active = $request->has('active') ? $request->boolean('active') : false;
            $slider->save();

            return redirect()->back()->with('success', 'El carrusel ha sido creado correctamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['error' => 'Error al crear el carrusel: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Prepara la vista de edición
     */
    public function update($id)
    {
        $slider = Banner::findOrFail($id);

        return view('admin.slider.editmodal', compact('slider'));
    }

    /**
     * Actualiza un banner existente (soporta slides de un solo medio y duales heredados).
     */
    public function edit(Request $request, $id)
    {
        $slider = Banner::findOrFail($id);
        $layout = $request->input('layout', $slider->is_single ? 'single' : 'dual');

        if ($layout === 'single') {
            return $this->editSingle($request, $slider);
        }

        return $this->editDual($request, $slider);
    }

    protected function editSingle(Request $request, Banner $slider)
    {
        $mediaType = $request->input('media_type', $slider->single_media_type);

        $rules = [
            'media_type'    => 'required|in:image,text,video,youtube',
            'title'         => $mediaType === 'text' ? 'required|string|max:255' : 'nullable|string|max:255',
            'subtitle'      => 'nullable|string|max:2000',
            'badge'         => 'nullable|string|max:80',
            'cta_text'      => 'nullable|string|max:80',
            'cta_url'       => 'nullable|string|max:500',
            'theme'         => 'nullable|in:emerald,gold,slate,sky',
            'sort_order'    => 'nullable|integer|min:-999|max:9999',
            'media_image'   => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:20480',
            'media_video'   => 'nullable|mimes:mp4,webm,mov,ogg|max:51200',
            'media_youtube' => 'nullable|url|max:500',
        ];

        $request->validate($rules, [
            'title.required'    => 'Para un slide de texto debe ingresar un título.',
            'media_image.image' => 'El archivo debe ser una imagen válida.',
            'media_video.mimes' => 'El video debe ser mp4, webm, mov u ogg.',
            'media_youtube.url' => 'El enlace de YouTube no tiene un formato válido.',
        ]);

        try {
            $slider->layout     = 'single';
            $slider->media_type = $mediaType;
            $slider->title      = $request->input('title');
            $slider->subtitle   = $request->input('subtitle');
            $slider->badge      = $request->input('badge');
            $slider->cta_text   = $request->input('cta_text');
            $slider->cta_url    = $request->input('cta_url');
            $slider->theme      = $request->input('theme', 'emerald');
            $slider->sort_order = (int) $request->input('sort_order', $slider->sort_order ?? 0);

            if ($mediaType === 'image' && $request->hasFile('media_image')) {
                $this->deleteLocalSliderFile($slider->media);
                $slider->media = $this->moveSliderFile($request->file('media_image'), 'slider_img_');
            } elseif ($mediaType === 'video' && $request->hasFile('media_video')) {
                $this->deleteLocalSliderFile($slider->media);
                $slider->media = $this->moveSliderFile($request->file('media_video'), 'slider_vid_');
            } elseif ($mediaType === 'youtube' && $request->filled('media_youtube')) {
                $this->deleteLocalSliderFile($slider->media);
                $slider->media = $request->input('media_youtube');
            } elseif ($mediaType === 'text') {
                $this->deleteLocalSliderFile($slider->media);
                $slider->media = null;
            }

            $slider->updated_at = Carbon::now();
            $slider->save();

            return redirect()->back()->with('success', 'El slide del carrusel ha sido actualizado correctamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['error' => 'Error al actualizar el slide: ' . $e->getMessage()]);
        }
    }

    protected function editDual(Request $request, Banner $slider)
    {
        $leftType = $request->input('left_type', 'image');
        $rightType = $request->input('right_type', 'image');

        $rules = [];
        $messages = [];

        if ($leftType === 'image') {
            $rules['image_left'] = 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:20480';
            $messages['image_left.image'] = 'El archivo del lado izquierdo debe ser una imagen.';
        } elseif ($leftType === 'video') {
            $rules['video_left'] = 'nullable|mimes:mp4,webm,mov,ogg|max:51200';
            $messages['video_left.mimes'] = 'El video izquierdo debe ser mp4, webm, mov u ogg.';
        } else {
            $rules['youtube_left'] = 'nullable|url';
        }

        if ($rightType === 'image') {
            $rules['image_right'] = 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:20480';
            $messages['image_right.image'] = 'El archivo del lado derecho debe ser una imagen.';
        } elseif ($rightType === 'video') {
            $rules['video_right'] = 'nullable|mimes:mp4,webm,mov,ogg|max:51200';
            $messages['video_right.mimes'] = 'El video derecho debe ser mp4, webm, mov u ogg.';
        } else {
            $rules['youtube_right'] = 'nullable|url';
        }

        $request->validate($rules, $messages);

        try {
            if ($leftType === 'image' && $request->hasFile('image_left')) {
                $this->deleteLocalSliderFile($slider->image_left);
                $slider->image_left = $this->moveSliderFile($request->file('image_left'), 'slider_left_');
            } elseif ($leftType === 'video' && $request->hasFile('video_left')) {
                $this->deleteLocalSliderFile($slider->image_left);
                $slider->image_left = $this->moveSliderFile($request->file('video_left'), 'slider_left_vid_');
            } elseif ($leftType === 'youtube' && $request->filled('youtube_left')) {
                $slider->image_left = $request->input('youtube_left');
            }

            if ($rightType === 'image' && $request->hasFile('image_right')) {
                $this->deleteLocalSliderFile($slider->image_right);
                $slider->image_right = $this->moveSliderFile($request->file('image_right'), 'slider_right_');
            } elseif ($rightType === 'video' && $request->hasFile('video_right')) {
                $this->deleteLocalSliderFile($slider->image_right);
                $slider->image_right = $this->moveSliderFile($request->file('video_right'), 'slider_right_vid_');
            } elseif ($rightType === 'youtube' && $request->filled('youtube_right')) {
                $slider->image_right = $request->input('youtube_right');
            }

            $slider->updated_at = Carbon::now();
            $slider->save();

            return redirect()->back()->with('success', 'El carrusel ha sido actualizado correctamente.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['error' => 'Error al actualizar el carrusel: ' . $e->getMessage()]);
        }
    }

    /**
     * Desactiva un banner (soft delete)
     */
    public function destroy($id)
    {
        $slider = Banner::findOrFail($id);
        $slider->active = false;
        $slider->save();

        return redirect()->back()->with('success', 'El carrusel ha sido desactivado.');
    }

    /**
     * Activa un banner
     */
    public function activate($id)
    {
        $slider = Banner::findOrFail($id);
        $slider->active = true;
        $slider->save();

        return redirect()->back()->with('success', 'El carrusel ha sido activado.');
    }

    /**
     * Elimina permanentemente un banner y sus archivos locales en images/slider.
     */
    public function delete($id)
    {
        $slider = Banner::findOrFail($id);

        $this->deleteLocalSliderFile($slider->media);
        $this->deleteLocalSliderFile($slider->image_left);
        $this->deleteLocalSliderFile($slider->image_right);

        $slider->delete();

        return redirect('show-slider')->with('success', 'El carrusel ha sido eliminado definitivamente.');
    }

    protected function moveSliderFile($file, string $prefix): string
    {
        $dir = public_path('images/slider');
        if (! file_exists($dir)) {
            mkdir($dir, 0775, true);
        }

        $name = uniqid($prefix) . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $name);

        return $name;
    }

    /**
     * Solo elimina archivos propios dentro de public/images/slider/ (nunca URLs externas
     * ni recursos compartidos como public/images/donate/*).
     */
    protected function deleteLocalSliderFile(?string $value): void
    {
        if (empty($value) || Str::startsWith($value, ['http://', 'https://', 'images/', '/images/'])) {
            return;
        }

        $path = public_path('images/slider/' . basename($value));
        if (is_file($path)) {
            @unlink($path);
        }
    }
}
