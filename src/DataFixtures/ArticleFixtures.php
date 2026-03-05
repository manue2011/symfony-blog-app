<?php

namespace App\DataFixtures;

use App\Entity\Article;
use App\Entity\Author;
use App\Entity\Category;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class ArticleFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('es_ES');


        $categories = [];
        $categoryNames = ['Tecnología', 'Deportes', 'Ciencia', 'Cultura', 'Política'];

        foreach ($categoryNames as $name) {
            $category = new Category();
            $category->setName($name);
            $category->setSlug(strtolower(str_replace(' ', '-', $name)));
            $manager->persist($category);
            $categories[] = $category;
        }


        $authors = [];
        for ($i = 0; $i < 5; $i++) {
            $author = new Author();
            $author->setName($faker->name());
            $author->setEmail($faker->email());
            $author->setBio($faker->paragraph());
            $manager->persist($author);
            $authors[] = $author;
        }


        for ($i = 0; $i < 50; $i++) {
            $article = new Article();
            $article->setTitle($faker->sentence(6));
            $article->setContent($faker->paragraphs(4, true));
            $article->setCreatedAt(new \DateTime($faker->dateTimeBetween('-1 year')->format('Y-m-d H:i:s')));
            $article->setCategory($categories[array_rand($categories)]);
            $article->setAuthor($authors[array_rand($authors)]);
            $manager->persist($article);
        }


        $manager->flush();
    }
}
