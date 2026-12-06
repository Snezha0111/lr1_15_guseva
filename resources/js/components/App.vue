<template>
    <div v-if="article != null" class="alert alert-primary" role="alert" style="position: fixed; top: 10px; right: 10px; z-index: 9999;">
        Добавлена новая статья <strong> <a :href="`/article/${article.id}`"> {{ article.name }}</a></strong>
    </div>
</template>

<script>
    export default {
        data() { return { article: null } },
        created() {
            // Слушаем канал test
            window.Echo.channel('test').listen('NewArticleEvent', (data) => {
                console.log('Пришло уведомление:', data);
                this.article = data.article; // Берем данные из ключа article
                
                // Через 5 секунд скрываем уведомление (опционально)
                setTimeout(() => {
                    this.article = null;
                }, 10000);
            })
        }
    }
</script>