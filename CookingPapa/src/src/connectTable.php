<?php

class connectTable
{
    public function connectTable(): mysqli
    {
        $link = mysqli_connect('db', 'recipe_user', 'recipe_pass_local', 'recipe_app');

        if (!$link) {
            // 要検討：だめだった時の処理をチャッピーと相談して決めたい。テーブル設定はあらかじめ決めるから考慮は不要？
            echo 'error::' . mysqli_connect_error();
        }
            return $link;
    }

    public function closeTable()
    {
        $link = $this->connectTable();
        $link->close();
    }
}
