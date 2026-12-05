<section id="destinos" class="home-destinations">

    <div class="home-container">

        <div class="home-section-heading">

            <div>

                <p class="home-eyebrow">ELIGE TU PRÓXIMA HISTORIA</p>
                <h2>Un país. Mil maneras de vivirlo.</h2>

            </div>

            <a class="home-text-link" href="#buscar-viaje">Planear un viaje <span aria-hidden="true">↗</span></a>

        </div>

        <div class="home-destination-grid">

            @foreach ([
                ['Mérida', 'Respira montaña', 'Andes', 'https://lh3.googleusercontent.com/aida-public/AB6AXuBh0QBTk5C85JTQwSx115V5DI6TTpBMn0hk_WkllLny7PrxsNQ03A81tpBMOWu1LQruJEztbzI8bOfGdx9hNJyE-MUqLlQy1ulnwkltr3ZsakFOlQkaHKTRvdxI6uCMrhggq0lIin2FBzEJKqnZEvS2S8L7UnU5KUSgK7bbzDSErrKJiSf4xr62BUqD778vdbqpH_73zeOuQmh9ZeqWhc_R3q5JKaPQ1ltJiulJkjr98LzPte-JzDcZcg8AAzUHKNwdMzrGxftd1w'],
                ['Puerto La Cruz', 'El mar te llama', 'Oriente', 'https://lh3.googleusercontent.com/aida-public/AB6AXuAo9WNFl3RjlJoMclRm2fCmE_6g1G6E-LDg_W2Um4ab63QCxQE9f_pEWEhwWiXmMS5HnZFaY__42jgdQHLSoKo1I0iw_oY5ZipXjZqpVFUym3d0dN2l_7NfvP4nnMsAW0cls2NDoUDtkqPCvz7hhz5kPXlNuW8v4fHwq25k14RpdU8oS9DL-3sEb7dYpQVx6yGPm1cWlslURgnDTBkkSMgI1JOihkgx5MBbTN7Dm2RmeySRlAerNOYSJN3oM5jQQB1iXo1Rz89L_Q'],
                ['San Cristóbal', 'Caminos que sorprenden', 'Táchira', 'https://lh3.googleusercontent.com/aida-public/AB6AXuCorVZgkgEbn5r--5lvoUyksIj-jKLcHKQuV7RuievC68iQV9f37uqyYhsVob5Q7Pv_YHcAlJ0ldbPLYzlSbHnDpB9t1XqIDMQaG1AlnRbWO1XPpXQTTeAzIhfQiIhHz8gGrPRi96jvW8tT6UYpL0KCebpup5x_u6sWh9jOCXovlhIJQXtTDAhnq5k2iHOOu4ktpzkXGGEQjBsgzsbHUZE0U9ETndAnjGqhsXmicekpIzCTY_O68UC_bAXJWJSTDAYs6lW9ZqsqZA'],
            ] as [$name, $description, $region, $image])
                <article class="home-destination">
                    <img src="{{ $image }}" alt="Paisaje de {{ $name }}" loading="lazy">
                    <span class="home-region">{{ $region }}</span>

                    <div class="home-destination-caption">

                        <p>{{ $description }}</p>
                        <h3>{{ $name }}</h3>

                    </div>

                </article>
            @endforeach

        </div>

    </div>

</section>
