
(() => {
  const KEYS = { products: 'elevenProductsV1', recipes: 'elevenRecipesV1', sales: 'elevenSalesV1', accounts: 'elevenAccountsV1' };
  const defaultProducts = [
    { id: "p-stella", name: "Stella Artois", category: "Cerveza", description: "Lager belga de perfil elegante, equilibrado y refrescante.", price: 4500, stock: 25, image: "imgs/stella.jpg", active: true },
    { id: "p-paulaner", name: "Paulaner Hefe-Weißbier", category: "Cerveza", description: "Cerveza de trigo alemana con notas suaves y espuma cremosa.", price: 3500, stock: 18, image: "imgs/cerveza alemana.jpeg", active: true },
    { id: "p-ron-caldas", name: "Ron Viejo de Caldas", category: "Ron", description: "Ron colombiano con notas cálidas, madera y caramelo.", price: 45000, stock: 12, image: "imgs/eleven.jpeg", active: true },
    { id: "p-red-label", name: "Johnnie Walker Red Label", category: "Whisky", description: "Whisky escocés vibrante con notas especiadas.", price: 85000, stock: 10, image: "", active: true },
    { id: "p-absolut", name: "Absolut Vodka", category: "Vodka", description: "Vodka versátil de perfil limpio y suave.", price: 65000, stock: 9, image: "", active: true },
    { id: "p-aguardiente", name: "Aguardiente Antioqueño", category: "Aguardiente", description: "Licor de anís con el sabor característico colombiano.", price: 16000, stock: 16, image: "", active: true },
    { id: "p-baltika", name: "Baltika 7 Premium", category: "Cerveza", description: "Cerveza lager de carácter suave, ideal para descubrir nuevos sabores.", price: 15000, stock: 15, image: "imgs/images.jpeg", active: true },
    { id: "p-corona", name: "Corona Extra 355 ml", category: "Cerveza", description: "Lager ligera y refrescante, ideal para servir bien fría.", price: 5000, stock: 30, image: "imgs/stella.jpg", active: true },
    { id: "p-club-colombia", name: "Club Colombia Dorada 330 ml", category: "Cerveza", description: "Cerveza colombiana dorada de sabor equilibrado.", price: 4000, stock: 24, image: "", active: true },
    { id: "p-budweiser", name: "Budweiser 330 ml", category: "Cerveza", description: "Lager americana ligera y refrescante.", price: 4500, stock: 24, image: "", active: true },
    { id: "p-erdinger", name: "Erdinger Weissbier 500 ml", category: "Cerveza", description: "Cerveza de trigo alemana, aromática y de cuerpo suave.", price: 13000, stock: 12, image: "imgs/cerveza alemana.jpeg", active: true },
    { id: "p-bitburger", name: "Bitburger Premium Pils 330 ml", category: "Cerveza", description: "Pils alemana con amargor definido y final seco.", price: 8500, stock: 18, image: "", active: true },
    { id: "p-mahou", name: "Mahou Cinco Estrellas 330 ml", category: "Cerveza", description: "Lager española de perfil maltoso y refrescante.", price: 7500, stock: 18, image: "", active: true },
    { id: "p-3cordilleras", name: "3 Cordilleras Mestiza 330 ml", category: "Cerveza", description: "Cerveza artesanal colombiana con personalidad y notas maltosas.", price: 6500, stock: 16, image: "", active: true },
    { id: "p-guinness", name: "Guinness Draught 440 ml", category: "Cerveza", description: "Stout irlandesa de notas tostadas y textura cremosa.", price: 16000, stock: 10, image: "", active: true },
    { id: "p-jack", name: "Jack Daniel’s Old No. 7 700 ml", category: "Whisky", description: "Whisky Tennessee con notas de vainilla, roble y caramelo.", price: 145000, stock: 8, image: "", active: true },
    { id: "p-black-label", name: "Johnnie Walker Black Label 12 años 700 ml", category: "Whisky", description: "Blend escocés con matices ahumados, frutales y especiados.", price: 165000, stock: 7, image: "", active: true },
    { id: "p-chivas", name: "Chivas Regal 12 años 700 ml", category: "Whisky", description: "Whisky escocés blended, suave y con notas de miel.", price: 170000, stock: 6, image: "", active: true },
    { id: "p-buchanans", name: "Buchanan’s Deluxe 12 años 750 ml", category: "Whisky", description: "Blend de carácter elegante con notas frutales y miel.", price: 185000, stock: 6, image: "", active: true },
    { id: "p-medellin", name: "Ron Medellín 8 años 750 ml", category: "Ron", description: "Ron añejado con notas de madera, vainilla y caramelo.", price: 58000, stock: 12, image: "", active: true },
    { id: "p-bacardi", name: "Bacardí Carta Blanca 750 ml", category: "Ron", description: "Ron blanco ligero, ideal para cócteles clásicos.", price: 70000, stock: 10, image: "", active: true },
    { id: "p-zacapa", name: "Ron Zacapa 23 750 ml", category: "Ron", description: "Ron añejo premium con notas dulces, especias y madera.", price: 320000, stock: 3, image: "", active: true },
    { id: "p-smirnoff", name: "Smirnoff No. 21 750 ml", category: "Vodka", description: "Vodka limpio y versátil para mezclas y coctelería.", price: 65000, stock: 10, image: "", active: true },
    { id: "p-absolut-citron", name: "Absolut Citron 750 ml", category: "Vodka", description: "Vodka con notas cítricas frescas de limón.", price: 75000, stock: 7, image: "", active: true },
    { id: "p-cuervo", name: "José Cuervo Especial 750 ml", category: "Tequila", description: "Tequila dorado para degustar o preparar margaritas.", price: 95000, stock: 8, image: "", active: true },
    { id: "p-olmeca", name: "Olmeca Altos Plata 750 ml", category: "Tequila", description: "Tequila blanco de perfil vegetal y cítrico.", price: 140000, stock: 5, image: "", active: true },
    { id: "p-gordons", name: "Gordon’s London Dry Gin 750 ml", category: "Gin", description: "Ginebra seca de enebro, ideal para gin tonic.", price: 85000, stock: 7, image: "", active: true },
    { id: "p-tanqueray", name: "Tanqueray London Dry Gin 750 ml", category: "Gin", description: "Ginebra de enebro y cítricos con perfil clásico.", price: 125000, stock: 5, image: "", active: true },
    { id: "p-amarillo", name: "Aguardiente Amarillo de Manzanares 750 ml", category: "Aguardiente", description: "Aguardiente colombiano de perfil anisado y notas cítricas.", price: 42000, stock: 12, image: "", active: true },
    { id: "p-nectar", name: "Aguardiente Néctar Club 750 ml", category: "Aguardiente", description: "Licor anisado colombiano para compartir en celebraciones.", price: 35000, stock: 12, image: "", active: true },
    { id: "p-casillero", name: "Casillero del Diablo Cabernet Sauvignon 750 ml", category: "Vino", description: "Vino tinto con notas de frutos rojos y especias.", price: 65000, stock: 9, image: "", active: true },
    { id: "p-gato-negro", name: "Gato Negro Merlot 750 ml", category: "Vino", description: "Vino tinto suave con notas frutales.", price: 45000, stock: 9, image: "", active: true },
    { id: "p-jpchenet", name: "JP. Chenet Ice Edition 750 ml", category: "Espumante", description: "Espumante de perfil frutal, pensado para servirse frío.", price: 78000, stock: 6, image: "", active: true },
    { id: "p-aperol", name: "Aperol 700 ml", category: "Aperitivo", description: "Aperitivo italiano de notas cítricas y amargas.", price: 110000, stock: 5, image: "", active: true },
    { id: "p-baileys", name: "Baileys Original Irish Cream 700 ml", category: "Cremas", description: "Licor cremoso con notas de cacao y café.", price: 95000, stock: 5, image: "", active: true },
    { id: "p-redbull", name: "Red Bull 250 ml", category: "Energizantes", description: "Bebida energizante para mezclar o servir fría.", price: 7500, stock: 24, image: "", active: true },
    { id: "p-cocacola", name: "Coca-Cola 1.5 L", category: "Mezcladores", description: "Gaseosa clásica para acompañar o preparar mezclas.", price: 8500, stock: 24, image: "", active: true },
    { id: "p-tonica", name: "Agua tónica 300 ml", category: "Mezcladores", description: "Mezclador carbonatado, ideal para gin tonic.", price: 5000, stock: 18, image: "", active: true },
    { id: "p-gingerbeer", name: "Ginger Beer 300 ml", category: "Mezcladores", description: "Bebida de jengibre con burbujas para coctelería.", price: 8000, stock: 12, image: "", active: true },
    { id: "p-pringles", name: "Papas Pringles Original 165 g", category: "Snacks", description: "Snack crujiente para acompañar reuniones.", price: 12000, stock: 12, image: "", active: true },
    { id: "p-mani", name: "Maní salado 100 g", category: "Snacks", description: "Maní tostado y salado en presentación para compartir.", price: 4000, stock: 25, image: "", active: true },
    { id: "p-nachos", name: "Nachos de maíz", category: "Snacks", description: "Nachos crujientes para acompañar con salsas.", price: 6000, stock: 15, image: "", active: true }
  ];
  const defaultRecipes = [
    { id: 'r-mojito', name: 'Mojito', category: 'Refrescantes', description: 'Fresco, cítrico y aromático, ideal para una tarde cálida.', ingredients: ['50 ml de ron blanco', '25 ml de zumo de lima', '2 cucharaditas de azúcar', '6-8 hojas de hierbabuena', 'Soda y hielo'], preparation: 'Machaca suavemente la hierbabuena con el azúcar y la lima. Agrega hielo, ron y completa con soda. Remueve y decora con hierbabuena y lima.', glass: 'Collins', time: '5 min', image: 'imgs/cocteles/mojito.jpg' },
    { id: 'r-margarita', name: 'Margarita', category: 'Clásicos', description: 'Equilibrio entre tequila, cítrico y un toque dulce.', ingredients: ['50 ml de tequila', '25 ml de triple sec', '25 ml de zumo de lima', 'Sal para escarchar', 'Hielo'], preparation: 'Escarcha el borde con sal. Agita tequila, triple sec, lima y hielo. Cuela en la copa y decora con una rodaja de lima.', glass: 'Copa Margarita', time: '5 min', image: 'imgs/cocteles/margarita.jpg' },
    { id: 'r-pina-colada', name: 'Piña Colada', category: 'Tropicales', description: 'Cremosa y tropical, con un perfil suave de coco y piña.', ingredients: ['50 ml de ron blanco', '90 ml de zumo de piña', '30 ml de crema de coco', 'Hielo triturado', 'Piña para decorar'], preparation: 'Licúa el ron, zumo de piña, crema de coco y hielo hasta lograr una textura cremosa. Sirve y decora con piña.', glass: 'Hurricane', time: '6 min', image: 'imgs/cocteles/pina-colada.jpg' },
    { id: 'r-tequila-sunrise', name: 'Tequila Sunrise', category: 'Tropicales', description: 'Colorido, sencillo y frutal, con un degradado de amanecer.', ingredients: ['45 ml de tequila', '90 ml de zumo de naranja', '15 ml de granadina', 'Hielo', 'Naranja y cereza'], preparation: 'Llena el vaso con hielo, agrega tequila y zumo de naranja. Vierte la granadina lentamente para crear el efecto de amanecer. No agites.', glass: 'Highball', time: '4 min', image: 'imgs/cocteles/tequila-sunrise.jpg' },
    { id: 'r-moscow-mule', name: 'Moscow Mule', category: 'Refrescantes', description: 'Refrescante y especiado, con notas cítricas y ginger beer.', ingredients: ['45 ml de vodka', '120 ml de ginger beer', '15 ml de zumo de lima', 'Hielo', 'Lima y hierbabuena'], preparation: 'Llena una taza con hielo. Añade vodka y lima. Completa con ginger beer, mezcla suavemente y decora.', glass: 'Taza de cobre', time: '4 min', image: 'imgs/cocteles/moscow-mule.jpg' },
    { id: 'r-old-fashioned', name: 'Old Fashioned', category: 'Clásicos', description: 'Intenso y elegante, con whisky, azúcar y bitters.', ingredients: ['45 ml de bourbon o rye', '1 terrón de azúcar', '2-3 golpes de Angostura', 'Un toque de agua', 'Hielo y piel de naranja'], preparation: 'Disuelve el azúcar con bitters y unas gotas de agua. Añade hielo y whisky. Remueve lentamente y termina con piel de naranja.', glass: 'Old Fashioned', time: '5 min', image: 'imgs/cocteles/old-fashioned.jpg' },
    { id: 'r-daiquiri', name: 'Daiquiri', category: 'Clásicos', description: 'Limpio y cítrico, un clásico cubano que destaca por su sencillez.', ingredients: ['60 ml de ron blanco', '25 ml de zumo de lima', '15 ml de jarabe simple', 'Hielo', 'Lima para decorar'], preparation: 'Agita todos los ingredientes con hielo durante unos segundos. Cuela en una copa fría y decora con lima.', glass: 'Copa fría', time: '4 min', image: 'imgs/cocteles/daiquiri.jpg' }
  ];
  const read = (key, fallback) => { try { const value = JSON.parse(localStorage.getItem(key)); return Array.isArray(value) ? value : fallback; } catch (_) { return fallback; } };
  const write = (key, value) => { localStorage.setItem(key, JSON.stringify(value)); return value; };
  const productsExpandedFlag = 'elevenCatalogExpandedV2';
  if (!localStorage.getItem(KEYS.products)) write(KEYS.products, defaultProducts);
  // Migración de una sola vez: agrega los productos nuevos sin borrar los cambios del administrador.
  if (localStorage.getItem(productsExpandedFlag) !== 'yes') {
    const current = read(KEYS.products, defaultProducts);
    const existingIds = new Set(current.map(item => item.id));
    const additions = defaultProducts.filter(item => !existingIds.has(item.id));
    if (additions.length) write(KEYS.products, [...current, ...additions]);
    localStorage.setItem(productsExpandedFlag, 'yes');
  }
  if (!localStorage.getItem(KEYS.recipes)) write(KEYS.recipes, defaultRecipes);
  if (!localStorage.getItem(KEYS.sales)) write(KEYS.sales, []);
  window.ElevenData = {
    keys: KEYS,
    getProducts: () => read(KEYS.products, defaultProducts),
    saveProducts: value => write(KEYS.products, value),
    getRecipes: () => read(KEYS.recipes, defaultRecipes),
    saveRecipes: value => write(KEYS.recipes, value),
    getSales: () => read(KEYS.sales, []),
    saveSales: value => write(KEYS.sales, value),
    getAccounts: () => read(KEYS.accounts, []),
    saveAccounts: value => write(KEYS.accounts, value),
    money: value => new Intl.NumberFormat('es-CO', { style: 'currency', currency: 'COP', maximumFractionDigits: 0 }).format(Number(value) || 0)
  };
})();
