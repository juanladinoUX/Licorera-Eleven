<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Receta;
class RecetasSeeder extends Seeder {
    public function run(): void {
        $rows = [
          ['Limonada de hierbabuena', 'Cítrica y refrescante', "2 limones\n8 hojas de hierbabuena\n200 ml de agua\nHielo", 'Mezcla el jugo de limón con el agua, añade la hierbabuena y sirve con hielo.', 'mojito.jpg', 5],
          ['Limonada de fresa', 'Bebida frutal', "5 fresas\n1 limón\n200 ml de agua\nHielo", 'Licúa las fresas con agua, incorpora el jugo de limón y sirve fría.', 'daiquiri.jpg', 7],
          ['Piña y coco sin alcohol', 'Combinación tropical', "150 ml de jugo de piña\n75 ml de leche de coco\nHielo", 'Licúa todos los ingredientes hasta obtener una bebida cremosa.', 'pina-colada.jpg', 5],
          ['Naranja tropical', 'Dulce con notas cítricas', "200 ml de jugo de naranja\n30 ml de granadina sin alcohol\nHielo", 'Sirve el jugo de naranja con hielo y agrega lentamente la granadina.', 'tequila-sunrise.jpg', 4],
          ['Limonada de jengibre', 'Refrescante y aromática', "200 ml de agua con gas\n1 limón\n1 rodaja fina de jengibre\nHielo", 'Combina el jugo de limón con jengibre y agua con gas. Sirve con hielo.', 'moscow-mule.jpg', 5],
          ['Maracuyá y naranja', 'Mezcla frutal suave', "100 ml de jugo de maracuyá\n100 ml de jugo de naranja\nHielo", 'Mezcla ambos jugos y sirve con hielo.', 'margarita.jpg', 4],
          ['Té frío de frutos rojos', 'Infusión aromática', "200 ml de té rojo frío\n4 frutos rojos\nHielo", 'Enfría la infusión, mezcla con los frutos rojos y sirve con hielo.', 'old-fashioned.jpg', 8],
        ];
        foreach ($rows as [$name,$description,$ingredients,$preparation,$image,$minutes]) {
            Receta::updateOrCreate(['Nombre_Receta'=>$name], [
             'Descripcion_Receta'=>$description,'Ingredientes'=>$ingredients,'Preparacion'=>$preparation,
             'Foto_Receta'=>$image,'Categoria_Receta'=>'Sin alcohol','Tiempo_Minutos'=>$minutes,'Estado_Receta'=>1
            ]);
        }
    }
}
