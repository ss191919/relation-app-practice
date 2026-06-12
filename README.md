# relation-app-practice

## 概要
COACHTECH 教材 Tutorial 9-5「リレーション ハンズオン演習」で作成した成果物です。
Eloquentのリレーション機能を利用し、投稿・コメント・タグを関連付けたブログシステムを作成しました。

## 使用技術
- PHP 8.x
- Laravel 10.x
- Eloquent ORM（hasMany / belongsTo / belongsToMany）
- MySQL

## 学んだこと
- 1対多・多対多リレーションの実装方法
- リレーションを利用した関連データの取得方法
- Eager LoadingによるN+1問題の回避方法

## 動作確認
- コンテナ起動 ./vendor/bin/sail up -d
- マイグレーション実行 ./vendor/bin/sail artisan migrate
- ブラウザで.  http://localhost/posts にアクセスし、投稿一覧・投稿詳細・タグ絞り込み機能を確認。
