<?php

namespace App\DataFixtures;

use App\Entity\Article;
use App\Entity\ArticleComment;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $titles = [
            'array_mapの便利な使い方',
            'PHP 8.0で追加された機能',
            'strposとstr_containsの比較',
            'json_decodeのエラーハンドリング',
            'クラスの継承とインターフェース',
            'DIコンテナの仕組み',
            '例外処理のベストプラクティス',
            'ジェネレーターを使ってメモリを節約する',
            'Composerの自動読み込み',
            '名前空間の定義方法'
        ];

        foreach ($titles as $title) {
            $article = new Article();
            $article->title = $title;
            $manager->persist($article);

            $commentCount = rand(50, 100);
            for ($i = 0; $i < $commentCount; $i++) {
                $comment = new ArticleComment();
                $comment->content = 'コメント内容 ' . ($i + 1);
                $comment->article = $article;
                $manager->persist($comment);
            }
        }

        $manager->flush();
    }
}
