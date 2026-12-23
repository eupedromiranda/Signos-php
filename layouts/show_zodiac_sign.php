<?php include 'header.php'; ?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h2 class="text-center my-4" style="font-family: 'Roboto', sans-serif; font-weight: 700; color: #4CAF50; text-shadow: 0 0 10px rgba(0, 200, 83, 0.8); font-size: 2.5rem;">
                Seu Signo
            </h2>
            <?php
            if (isset($_GET['birthdate'])) {
                $birthdate = $_GET['birthdate'];
                $day = (int)date('d', strtotime($birthdate));
                $month = (int)date('m', strtotime($birthdate));
                $formattedBirth = sprintf('%02d-%02d', $month, $day);

                $signoEncontrado = '';
                $descricaoSigno = '';
                $corSigno = '';
                $positivos = '';
                $negativos = '';

                $coresSignos = [
                    'Áries'       => 'rgba(255, 87, 51, 0.8)',
                    'Touro'       => 'rgba(76, 175, 80, 0.8)',
                    'Gêmeos'      => 'rgba(255, 235, 59, 0.8)',
                    'Câncer'      => 'rgba(33, 150, 243, 0.8)',
                    'Leão'        => 'rgba(255, 193, 7, 0.8)',
                    'Virgem'      => 'rgba(139, 195, 74, 0.8)',
                    'Libra'       => 'rgba(63, 81, 181, 0.8)',
                    'Escorpião'   => 'rgba(156, 39, 176, 0.8)',
                    'Sagitário'   => 'rgba(255, 152, 0, 0.8)',
                    'Capricórnio' => 'rgba(121, 85, 72, 0.8)',
                    'Aquário'     => 'rgba(0, 188, 212, 0.8)',
                    'Peixes'      => 'rgba(0, 150, 136, 0.8)'
                ];

                $xml = simplexml_load_file('../signos.xml') or die("Erro ao carregar o XML.");

                foreach ($xml->signo as $signo) {
                    $inicio = (string)$signo->inicio;
                    $fim = (string)$signo->fim;

                    if ($inicio > $fim) {
                        if ($formattedBirth >= $inicio || $formattedBirth <= $fim) {
                            $signoEncontrado = (string)$signo->nome;
                            $descricaoSigno = (string)$signo->descricao;
                            $positivos = (string)$signo->positivos;
                            $negativos = (string)$signo->negativos;
                            $corSigno = $coresSignos[$signoEncontrado] ?? 'rgba(0, 0, 0, 0.8)';
                            break;
                        }
                    } else {
                        if ($formattedBirth >= $inicio && $formattedBirth <= $fim) {
                            $signoEncontrado = (string)$signo->nome;
                            $descricaoSigno = (string)$signo->descricao;
                            $positivos = (string)$signo->positivos;
                            $negativos = (string)$signo->negativos;
                            $corSigno = $coresSignos[$signoEncontrado] ?? 'rgba(0, 0, 0, 0.8)';
                            break;
                        }
                    }
                }

                if ($signoEncontrado) {
                    echo "<div class='alert signo-alert' style='background-color: $corSigno; border-radius: 12px; color: #fff; box-shadow: 0 0 20px $corSigno;'>";
                    echo "<h4 class='signo-titulo' style='font-weight: bold;'>$signoEncontrado</h4>";
                    echo "<p class='signo-descricao'><strong>Descrição:</strong> $descricaoSigno</p>";
                    echo "<p class='signo-positivos'><strong>Pontos Positivos:</strong> $positivos</p>";
                    echo "<p class='signo-negativos'><strong>Pontos Negativos:</strong> $negativos</p>";
                    echo "</div>";
                } else {
                    echo "<div class='alert alert-warning text-center' style='border-radius: 8px; box-shadow: 0 0 15px rgba(255, 193, 7, 0.8);'>Signo não encontrado.</div>";
                }
            } else {
                echo "<div class='alert alert-danger' style='border-radius: 8px; box-shadow: 0 0 15px rgba(255, 87, 51, 0.8);'>Data de nascimento não informada.</div>";
            }
            ?>
            <div class="text-center mt-4">
                <a href="index.php" class="btn btn-secondary" style="border-radius: 30px; padding: 10px 20px; font-weight: bold; text-transform: uppercase; transition: background-color 0.3s ease; background-color: #333; color: #fff;">
                    Descobrir outro signo
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
