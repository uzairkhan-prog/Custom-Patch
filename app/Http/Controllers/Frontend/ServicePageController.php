<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Portfolio;
use App\Models\Blog;

class ServicePageController extends Controller
{
    public function index()
    {
        $services = Service::paginate(6); // Adjust the number of items per page
        $portfolios = Portfolio::all();
        $blogs = Blog::paginate(3); // 3 items per page
        return view('service', compact('services', 'portfolios', 'blogs'));
    }

    public function showPatchPage($patchType)
    {
        $blogs = Blog::paginate(3); // 3 items per page
        // Define the service details for patch type
        $services = [
            'embroidered' => [
                'name' => 'Embroidered Patches',
                'description' => 'Embroidered patches are a classic and timeless choice for custom branding. With intricate stitching and premium threads, these patches add depth, texture, and vibrancy to any garment or accessory. Ideal for a range of applications, from uniforms and corporate branding to sports teams and fashion apparel, embroidered patches offer a durable and high-quality finish. Whether you need a simple logo or a complex design, our embroidery services can bring your vision to life with precision and professionalism.',
                'overview' => 'Our embroidered patches are crafted using state-of-the-art embroidery machines that allow for intricate designs, with fine details and sharp edges. We offer both small and large-scale production runs to accommodate your specific needs. The high-quality threads used ensure that your design remains vibrant and durable, even after multiple washes. Embroidered patches are perfect for adding a touch of elegance and durability to any fabric, making them an ideal choice for fashion brands, promotional items, or corporate uniforms.',
                'howToGet' => 'To order embroidered patches, simply provide us with your design or logo. We will create a custom quote and send you a sample to review. After you approve the design, we will start the production and deliver your patches within the agreed timeframe. You can easily place your order online or by contacting our customer service team for further assistance.',
            ],
            'woven' => [
                'name' => 'Woven Patches',
                'description' => 'Woven patches offer a high level of detail and a smooth, flat finish, making them ideal for designs with fine lines or small text. These patches are made by weaving threads together to create a detailed, clear image. Woven patches are a popular choice for logos, intricate designs, or when fine details are essential. Lightweight and durable, woven patches can be sewn onto a wide range of fabrics, making them versatile for both fashion and promotional purposes.',
                'overview' => 'Our woven patches are created using advanced weaving techniques that produce incredibly fine details. The result is a smooth, uniform finish that offers excellent clarity for intricate designs. Because of their lightweight nature, woven patches are ideal for use on garments that need a clean and professional look. They maintain their sharpness and vibrancy even after repeated washing, ensuring long-lasting wear. Woven patches are perfect for brands, events, or sports teams that require a crisp and elegant design.',
                'howToGet' => 'To get woven patches, send us your design or logo. Our design team will work with you to make sure the details are captured perfectly in the woven design. Once you approve the digital proof, we will proceed with the manufacturing process. Woven patches are available in various sizes and shapes to suit your specific needs.',
            ],
            'pvc' => [
                'name' => 'PVC Patches',
                'description' => 'PVC patches are a durable and flexible option for creating bold, high-quality designs. These patches are made from a soft, rubber-like material that allows for vibrant, detailed designs that stand out. PVC patches are highly customizable and are perfect for designs that require raised or 3D elements. Ideal for Uniform Patches, casual fashion, and outdoor gear, PVC patches provide a unique look and feel that can withstand the elements and maintain their color and texture over time.',
                'overview' => 'Our PVC patches are made from high-quality, weather-resistant materials that ensure durability and long-lasting performance. The flexible nature of PVC allows for detailed, raised designs, giving your patches a 3D effect that’s hard to miss. Whether you want a simple logo or an intricate design, PVC patches are an excellent choice for outdoor apparel, backpacks, hats, and more. They are also highly resistant to wear and tear, making them a perfect solution for products that undergo heavy use.',
                'howToGet' => 'To order PVC patches, simply send us your design, and our team will create a 3D mockup for your approval. Once you approve the design, we will begin production and provide you with your patches. PVC patches are perfect for large orders and customizations, and we offer a variety of shapes, sizes, and colors to suit your needs.',
            ],
            'leather' => [
                'name' => 'Leather Patches',
                'description' => 'Leather patches provide a premium, rustic, and stylish look for custom apparel and accessories. Made from high-quality leather, these patches can be embossed, debossed, or engraved with your design. Leather patches are perfect for brands or individuals looking for a sophisticated, natural, and tactile patch. Ideal for denim, jackets, bags, or hats, leather patches create a timeless, rugged appearance that adds value and uniqueness to your product.',
                'overview' => 'Our leather patches are made from premium, genuine leather, ensuring that each patch has a distinct texture and appearance. We offer a variety of leather finishes, including smooth, textured, and distressed, to match your desired aesthetic. Whether you need embossed designs or engraved logos, leather patches provide a durable and long-lasting solution. The natural qualities of leather give each patch its unique charm, making them a great choice for high-end fashion, outdoor apparel, or custom accessories.',
                'howToGet' => 'To get leather patches, simply send us your design, and we will work with you to select the perfect type of leather and finish for your patch. After you approve the digital proof, we’ll start production. Leather patches are a great option for custom collections, and we can create small or large batches depending on your requirements.',
            ],
            'dtf' => [
                'name' => 'DTF Patches',
                'description' => 'Direct-to-Film (DTF) patches are a cutting-edge solution for creating vibrant, full-color designs on fabric. Using the DTF printing process, your designs are printed onto a special film and then transferred onto the fabric with heat and pressure. This allows for highly detailed and complex color gradients that are perfect for custom designs, logos, and artwork. DTF patches are a cost-effective alternative to traditional embroidery and provide a high level of flexibility and detail.',
                'overview' => 'Our DTF patches offer a vibrant and precise printing process that’s ideal for detailed and multi-colored designs. Unlike traditional embroidery, DTF printing doesn’t require thread, which makes it possible to print on smaller orders with ease. These patches are soft, flexible, and breathable, offering a comfortable finish on any fabric. Whether you’re looking for complex artwork, gradients, or photographic designs, DTF patches can deliver the level of detail you need with minimal setup time.',
                'howToGet' => 'To get DTF patches, send us your design, and we’ll print a sample for your approval. Once the sample is approved, we’ll proceed with the production of your patches. DTF patches are an excellent choice for full-color designs and are available in various sizes and shapes to fit your needs.',
            ],
            'sublimated' => [
                'name' => 'Sublimated Patches',
                'description' => 'Sublimation printing on patches is a process that allows for full-color, all-over designs to be printed directly onto fabric. Unlike other methods, sublimation ensures that the design becomes a part of the fabric, providing a soft, durable, and vibrant finish. Sublimated patches are ideal for intricate, multi-color logos, detailed images, and photographic designs that require high fidelity. This method is perfect for promotional items, sports teams, and custom fashion apparel.',
                'overview' => 'Our sublimated patches are produced using state-of-the-art sublimation printing technology that guarantees bright, crisp colors and exceptional detail. Since the design is printed directly onto the fabric, sublimation allows for complex patterns and high-quality color transitions. These patches are soft to the touch and maintain their vibrant colors, even after repeated washes, making them ideal for activewear and promotional products.',
                'howToGet' => 'To get sublimated patches, send us your artwork, and we will prepare a digital mockup for you. After you approve the design, we will print the patches and ship them to you. Sublimated patches are available in various sizes and are a great choice for high-detail, full-color designs.',
            ],
            'chenille' => [
                'name' => 'Chenille Patches',
                'description' => 'Chenille patches are known for their plush, textured appearance that adds a luxurious and tactile feel to any garment. Made from soft, thick yarns, chenille patches are perfect for bold, vintage-inspired designs or varsity jackets. These patches are often used for sports teams, schools, or brands that want to create a memorable and iconic look with a touch of nostalgia.',
                'overview' => 'Our chenille patches are produced using a traditional method that involves stitching a special yarn to create a raised, velvety texture. The result is a patch with a plush, premium feel that stands out. Chenille patches are perfect for designs that need to be bold and attention-grabbing. They are often used on jackets, uniforms, and hats to create a lasting impression.',
                'howToGet' => 'To get chenille patches, simply send us your design, and our team will help create the perfect patch for you. Once you approve the design, we’ll begin production, and you’ll receive your chenille patches in the size and shape you need.',
            ],
        ];

        // Check if the patch type exists
        if (!array_key_exists($patchType, $services)) {
            abort(404);
        }

        // Pass the data to the view
        return view('services.details', [
            'serviceName' => $services[$patchType]['name'],
            'serviceDescription' => $services[$patchType]['description'],
            'serviceOverview' => $services[$patchType]['overview'],
            'serviceHowToGet' => $services[$patchType]['howToGet'],
            'patchType' => $patchType
        ], compact('blogs'));
    }

    // Display a single blog post by ID
    public function show($id)
    {
        $services = Service::all();
        $service = Service::findOrFail($id);
        $portfolios = Portfolio::all();
        $latestServices = Service::latest()->take(2)->get();
        return view('services.service-single', compact('services', 'service', 'latestServices', 'portfolios'));
    }
}
