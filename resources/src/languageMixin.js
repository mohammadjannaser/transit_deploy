export default {
    computed: {
        isPersianLanguage() {
            return this.$i18n.locale === 'fa'; // Adjust as needed
        }
    },
    mounted() {
        if (this.isPersianLanguage) {
            document.documentElement.classList.add('persian-font');
        } else {
            document.documentElement.classList.remove('persian-font');
        }
    },
    watch: {
        '$i18n.locale'(newLocale) {
            if (newLocale === 'fa') {
                document.documentElement.classList.add('persian-font');
            } else {
                document.documentElement.classList.remove('persian-font');
            }
        }
    }
};
