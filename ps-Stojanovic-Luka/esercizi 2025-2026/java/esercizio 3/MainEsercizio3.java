class MainEsercizio3NonPublic {
    int conteggio = 0;

    public MainEsercizio3NonPublic() {
        int max = 100000;
        for (int i = 1; i <= max; i++) {
            if (i % 7 == 0) {
                conteggio++;
            }
        }
        System.out.println("(dup) Il numero di numeri divisibili per 7 è: " + conteggio);
    }

    public static void main(String[] args) {
        new MainEsercizio3NonPublic();
    }
}
