<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="./css/style.css" rel="stylesheet">
    <link href="./css/stylePrio.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
    <title> Gestion </title>
    <script>
        function dragstartHandler(event) {
            event.dataTransfer.setData("text", event.target.id);
        }
        function dragoverHandler(event) {
            event.preventDefault();
        }
        function dropHandler(event) {
            event.preventDefault();
            const data = event.dataTransfer.getData("text");
            event.target.appendChild(document.getElementById(data));
        }
    </script>
</head>
<body class="p-5">


    <h1> Mon gestionnaire de tâches </h1>
    <p> Déplacer manuellement chaque tâche dans les colonnes que vous souhaitez</p>

    <div class="table-responsive">
        <table class="table table-striped table-hover table-bordered">
            <thead class="table-dark">
            <tr>
                <th> À faire </th>
                <th> En cours </th>
                <th> Bloqué </th>
                <th> À valider </th>
                <th> Fini </th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td ondrop="dropHandler(event)" ondragover="dragoverHandler(event)">
                    <div id="carte1" class="card cardTask cardPrioOne" draggable="true" ondragstart="dragstartHandler(event)">
                        <div class="card-header">
                            <p> Nom de la tâche1 </p>
                        </div>
                        <div class="card-body">
                            <div class="line">
                                <strong><u>Description :</u></strong>
                                <span>Le but est de finir de coder cette interface afin de pouvoir passer à la partie SQL et PHP MDR on vas s'éclater</span>
                            </div>
                            <div class="line">
                                <strong><u>Difficulté :</u></strong>
                                <span>XXL</span>
                            </div>
                            <div class="line">
                                <strong><u>Date début :</u></strong>
                                <span>03/05/2025</span>
                            </div>
                            <div class="line">
                                <strong><u>Date fin :</u></strong>
                                <span>10/05/2025</span>
                            </div>

                        </div>
                    </div>

                    <div id="carte2" class="card cardTask cardPrioTwo" draggable="true" ondragstart="dragstartHandler(event)">
                        <div class="card-header">
                            <p> Nom de la tâche2 </p>
                        </div>
                        <div class="card-body">
                            <div class="line">
                                <strong><u>Description :</u></strong>
                                <span>Le but est de finir de coder cette interface afin de pouvoir passer à la partie SQL et PHP MDR on vas s'éclater</span>
                            </div>
                            <div class="line">
                                <strong><u>Difficulté :</u></strong>
                                <span>XXL</span>
                            </div>
                            <div class="line">
                                <strong><u>Date début :</u></strong>
                                <span>03/05/2025</span>
                            </div>
                            <div class="line">
                                <strong><u>Date fin :</u></strong>
                                <span>10/05/2025</span>
                            </div>

                        </div>
                    </div>

                    <div id="carte3" class="card cardTask cardPrioThree" draggable="true" ondragstart="dragstartHandler(event)">
                        <div class="card-header">
                            <p> Nom de la tâche3 </p>
                        </div>
                        <div class="card-body">
                            <div class="line">
                                <strong><u>Description :</u></strong>
                                <span>Le but est de finir de coder cette interface afin de pouvoir passer à la partie SQL et PHP MDR on vas s'éclater</span>
                            </div>
                            <div class="line">
                                <strong><u>Difficulté :</u></strong>
                                <span>XXL</span>
                            </div>
                            <div class="line">
                                <strong><u>Date début :</u></strong>
                                <span>03/05/2025</span>
                            </div>
                            <div class="line">
                                <strong><u>Date fin :</u></strong>
                                <span>10/05/2025</span>
                            </div>

                        </div>
                    </div>

                    <div id="carte4" class="card cardTask cardPrioFour" draggable="true" ondragstart="dragstartHandler(event)">
                        <div class="card-header">
                            <p> Nom de la tâche4 </p>
                        </div>
                        <div class="card-body">
                            <div class="line">
                                <strong><u>Description :</u></strong>
                                <span>Le but est de finir de coder cette interface afin de pouvoir passer à la partie SQL et PHP MDR on vas s'éclater</span>
                            </div>
                            <div class="line">
                                <strong><u>Difficulté :</u></strong>
                                <span>XXL</span>
                            </div>
                            <div class="line">
                                <strong><u>Date début :</u></strong>
                                <span>03/05/2025</span>
                            </div>
                            <div class="line">
                                <strong><u>Date fin :</u></strong>
                                <span>10/05/2025</span>
                            </div>

                        </div>
                    </div>

                    <div id="carte5" class="card cardTask cardPrioFive" draggable="true" ondragstart="dragstartHandler(event)">
                        <div class="card-header">
                            <p> Nom de la tâche5 </p>
                        </div>
                        <div class="card-body">
                            <div class="line">
                                <strong><u>Description :</u></strong>
                                <span>Le but est de finir de coder cette interface afin de pouvoir passer à la partie SQL et PHP MDR on vas s'éclater</span>
                            </div>
                            <div class="line">
                                <strong><u>Difficulté :</u></strong>
                                <span>XXL</span>
                            </div>
                            <div class="line">
                                <strong><u>Date début :</u></strong>
                                <span>03/05/2025</span>
                            </div>
                            <div class="line">
                                <strong><u>Date fin :</u></strong>
                                <span>10/05/2025</span>
                            </div>

                        </div>
                    </div>





                    <div id="carte6" class="card cardTask cardPrioSix" draggable="true" ondragstart="dragstartHandler(event)">
                        <div class="card-header">
                            <p> Nom de la tâche6 </p>
                        </div>
                        <div class="card-body">
                            <div class="line">
                                <strong><u>Description :</u></strong>
                                <span>Le but est de finir de coder cette interface afin de pouvoir passer à la partie SQL et PHP MDR on vas s'éclater</span>
                            </div>
                            <div class="line">
                                <strong><u>Difficulté :</u></strong>
                                <span>XXL</span>
                            </div>
                            <div class="line">
                                <strong><u>Date début :</u></strong>
                                <span>03/05/2025</span>
                            </div>
                            <div class="line">
                                <strong><u>Date fin :</u></strong>
                                <span>10/05/2025</span>
                            </div>

                        </div>
                    </div>
                </td>
                <td ondrop="dropHandler(event)" ondragover="dragoverHandler(event)">

                </td>
                <td ondrop="dropHandler(event)" ondragover="dragoverHandler(event)">

                </td>
                <td ondrop="dropHandler(event)" ondragover="dragoverHandler(event)">

                </td>
                <td ondrop="dropHandler(event)" ondragover="dragoverHandler(event)">

                </td>
            </tr>
            </tbody>
        </table>
    </div>







</body>
<footer>

    <!-- <div class="card">
        <div class="card-header">
            <h1> Salut, bienvenue jeune dévelppeur </h1>
        </div>
        <div class="card-body">
            <p> On va s'amuser !</p>
        </div>
        <div class="card-footer">
            <p> Suis-moi sur mes réseaux sociaux : </p>
            <a class="link-dark" href="https:google.fr"> Ici </a>
        </div>
    </div>-->


</footer>
</html>
