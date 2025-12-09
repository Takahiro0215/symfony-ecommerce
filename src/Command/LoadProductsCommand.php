<?php

namespace App\Command;

use App\Entity\Product;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:load-products',
    description: 'Load initial products into the database',
)]
class LoadProductsCommand extends Command
{
    public function __construct(private readonly EntityManagerInterface $entityManager)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $datas = [
            ["Pack de vêtements", "Un ensemble complet de vêtements essentiels pour toute occasion.", 79.99, 7, "All-Clothing-Pack.jpg"],
            ["Hoodie noir", "Un hoodie noir confortable et idéal pour les journées plus fraîches.", 49.99, 6, "Black-Hoodie.jpg"],
            ["Polo bleu", "Un polo bleu élégant parfait pour un style décontracté.", 29.99, 8, "Blue-Polo-Shirt.jpg"],
            ["Chandail en cachemire", "Un chandail en cachemire doux et luxueux pour un confort supérieur.", 89.99, 4, "Cashmere-Sweater.jpg"],
            ["Cintres à vêtements", "Un ensemble de cintres solides pour organiser vos vêtements.", 19.99, 10, "Clothes-Hangers.jpg"],
            ["Pack de vêtements variés", "Un assortiment de vêtements polyvalents pour divers besoins.", 69.99, 5, "Clothing-Pack.jpg"],
            ["Costumes variés", "Un pack de costumes élégants adaptés aux occasions spéciales.", 99.99, 3, "Costume-Packs.jpg"],
            ["Robe sur cintre", "Une robe élégante suspendue qui convient aux sorties habillées.", 49.99, 6, "Dress-On-Hanger.jpg"],
            ["Robe classique", "Une robe simple et élégante parfaite pour une allure féminine.", 59.99, 7, "Dress.jpg"],
            ["Chemise élégante", "Une chemise chic et bien taillée pour le travail ou les événements.", 39.99, 8, "Elegance-Shirt.jpg"],
            ["Vêtements pliés", "Un lot de vêtements pliés soigneusement pour un rangement optimal.", 29.99, 9, "Folded-Clothes.jpg"],
            ["Chemises pliées", "Des chemises pliées prêtes à porter pour un style professionnel.", 34.99, 6, "Folded-Shirts.jpg"],
            ["Veste en denim indigo", "Une veste en denim indigo durable et stylée.", 59.99, 5, "Indigo-Denim-Jacket.jpg"],
            ["Vestes variées", "Un ensemble de vestes chaudes et tendances.", 79.99, 4, "Jackets.jpg"],
            ["Chandail tricoté", "Un chandail en tricot douillet idéal pour l’hiver.", 44.99, 7, "Knitted-Sweater.jpg"],
            ["T-shirt manches longues", "Un t-shirt à manches longues confortable pour un usage quotidien.", 24.99, 10, "Long-Sleeve-T-Shirt.jpg"],
            ["Pile de chandails", "Une pile de chandails chauds et confortables.", 54.99, 5, "Pile-Of-Sweaters.jpg"],
            ["Penderie", "Une sélection de vêtements accrochés pour un style varié.", 39.99, 6, "Row.jpg"],
            ["Robe en chiffon", "Une robe légère en chiffon parfaite pour l’été.", 49.99, 8, "Shiffon-Dress.jpg"],
            ["Chemise basique", "Une chemise classique et polyvalente.", 27.99, 9, "Shirt.jpg"],
            ["Vêtements tendance", "Un ensemble de vêtements tendance pour améliorer votre look.", 69.99, 4, "Stack-Of-Trendy-Bright.jpg"],
            ["Vêtements en laine", "Un lot de vêtements en laine chaude pour l’hiver.", 74.99, 3, "Stacked-Woolen.jpg"],
            ["Sweat rouge", "Un sweat-shirt rouge confortable et moderne.", 34.99, 6, "Sweat-Shirt-Rouge.jpg"],
            ["T-shirts variés", "Un ensemble de t-shirts colorés pour un style décontracté.", 22.99, 10, "T-shirts.jpg"],
            ["T-shirt rouge", "Un t-shirt rouge vif idéal pour un look simple et propre.", 19.99, 10, "Tee-Shirt-Red.jpg"],
            ["Pulls d’hiver", "Deux pulls d’hiver chauds et élégants.", 59.99, 5, "Two-Winter-Sweaters.jpg"],
            ["Robe femme", "Une robe féminine isolée, parfaite pour les occasions spéciales.", 64.99, 4, "Woman-Dress-Isolated.jpg"],
            ["Vêtements pour femmes", "Une collection de vêtements modernes pour femmes.", 79.99, 7, "Women's-Clothing.jpg"],
        ];

        $io->title("Loading product data");
        $io->progressStart(count($datas));

        foreach ($datas as [$name, $description, $price, $stock, $image]) {
            $product = new Product();
            $product->setName($name);
            $product->setDescription($description);
            $product->setPrice($price);
            $product->setStock($stock);
            $product->setImage($image);
            $product->setCreatedAt(new \DateTimeImmutable());
            $product->setUpdatedAt(null);
            $this->entityManager->persist($product);
            $io->progressAdvance();
        }

$this->entityManager->flush();
$io->progressFinish();


        $io->success("Products loaded successfully!");

        return Command::SUCCESS;
    }
}
