@extends('layouts.app')

@section('page-title', __('Pipleline'))
@section('page-heading', __('Users'))

@section('breadcrumbs')
    <li class="breadcrumb-item active">
        @lang('Users')
    </li>
@stop



@section('content')

    <div class="row">
        <div class="col-md-6">
            <h1>Pipeline </h1>
        </div>
        <div class="col-md-12 separator mb-5"></div>
    </div>


    @include('partials.messages')
    <div class="card">
        <div class="card-body" style="padding:0px !important;">
            <div class="row">
                <div class="col-md-6">
                    <div class="card mb-4 progress-banner count-bars">
                        <div class="card-body">
                            <p class="lead ">Total Properties</p>
                            <p class="text-small " id="property_count"> </p>

                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card mb-4 progress-banner count-bars">
                        <div class="card-body">
                            <p class="lead ">Total Commission Amount</p>

                            <p class="text-small" id="total_price"></p>
                        </div>
                    </div>
                </div>
            </div>
            <div id="loadingScreen">
                <div class="loader"></div>
            </div>
            <div class="boards overflow-auto p-0" id="boardsContainer">
            </div>
        </div>
    </div>




@stop
@section('styles')
    {!! HTML::style('css/kanban.css') !!}

@section('scripts')



    <script type="application/javascript">
        //variables
        let cardBeignDragged;
        let dropzones = document.querySelectorAll('.dropzone');
        let priorities;
        // let cards = document.querySelectorAll('.kanbanCard');
        let dataColors = [
            {color:"yellow", title:"opportunity"},
            {color:"green", title:"negotiation"},
            {color:"blue", title:"closing"},
            {color:"purple", title:"confirmed"},
            {color:"red", title:"amend & resent"}
        ];
        let dataCards = {
            config:{
                maxid:0
            },
            cards:[]
        };
        let theme="light";
        //initialize

        $(document).ready(()=>{

            $.ajax({url: '/crm/pipeline-data',
                success: function(result){
                    localStorage.setItem("@kanban:data",JSON.stringify(result));
                    createBoard();
                    console.log(result.count)
                    $("#property_count").html(result.count);
                    $("#total_price").html((result.sum_commission_sale) + ' BDS');
                }
            });

        });

        function createBoard() {
            $("#loadingScreen").addClass("d-none");

            theme = localStorage.getItem('@kanban:theme');

            if(theme){
                $("body").addClass(`${theme==="light"?"":"darkmode"}`);
            }

            initializeBoards();

            if(JSON.parse(localStorage.getItem('@kanban:data'))){
                dataCards = JSON.parse(localStorage.getItem('@kanban:data'));
                initializeComponents(dataCards);
            }

            initializeCards();
        }

        //functions
        function initializeBoards(){
            dataColors.forEach(item=>{
                let htmlString = `
        <div class="board">
            <h3 class="text-center">${item.title.toUpperCase()}</h3>
            <div class="dropzone" id="${item.color}">

            </div>
        </div>
        `
                $("#boardsContainer").append(htmlString)
            });

            let dropzones = document.querySelectorAll('.dropzone');

            dropzones.forEach(dropzone=>{
                dropzone.addEventListener('dragenter', dragenter);
                dropzone.addEventListener('dragover', dragover);
                dropzone.addEventListener('dragleave', dragleave);
                dropzone.addEventListener('drop', drop);
            });
        }

        function initializeCards(){
            cards = document.querySelectorAll('.kanbanCard');

            cards.forEach(card=>{
                card.addEventListener('dragstart', dragstart);
                card.addEventListener('drag', drag);
                card.addEventListener('dragend', dragend);
            });
        }

        function initializeComponents(dataArray){
            //create all the stored cards and put inside of the todo area
            dataArray.cards.forEach(card=>{
                appendComponents(card);
            })
        }

        function appendComponents(card){
            //creates new card inside of the todo area
            let htmlString = `
        <div id=${card.id.toString()} class="kanbanCard ${card.position}" draggable="true">
            <div class="content">
                <h4 class="title" >${card.title}</h4>
                <p class="description">${card.description}</p>
                <p style="margin-bottom:0px">Sale Price:  ${card.sale_price} ${card.currency}</p>
                 <p>Sale Commission:  ${card.sale_commission} ${card.currency}</p>
            </div>
            <form class="row mx-auto justify-content-between">
                <span id="span-${card.id.toString()}" onclick="togglePriority(event)" class="material-icons priority ${card.priority? "is-priority": ""}">
                    <b>${card.price} ${card.currency}</b>
                </span><br>

                <button class="invisibleBtn">

                </button>
            </form>
        </div>
    `
            $(`#${card.position}`).append(htmlString);
            priorities = document.querySelectorAll(".priority");
        }

        function togglePriority(event){
            event.target.classList.toggle("is-priority");
            dataCards.cards.forEach(card=>{
                if(event.target.id.split('-')[1] === card.id.toString()){
                    card.priority=card.priority?false:true;
                }
            })
            save();
        }

        function deleteCard(id){
            dataCards.cards.forEach(card=>{
                if(card.id === id){
                    let index = dataCards.cards.indexOf(card);
                    console.log(index)
                    dataCards.cards.splice(index, 1);
                    console.log(dataCards.cards);
                    save();
                }
            })
        }


        function removeClasses(cardBeignDragged, color){
            cardBeignDragged.classList.remove('red');
            cardBeignDragged.classList.remove('blue');
            cardBeignDragged.classList.remove('purple');
            cardBeignDragged.classList.remove('green');
            cardBeignDragged.classList.remove('yellow');
            cardBeignDragged.classList.add(color);
            position(cardBeignDragged, color);
        }

        function save(){
            localStorage.setItem('@kanban:data', JSON.stringify(dataCards));
        }

        function position(cardBeignDragged, color){
            const index = dataCards.cards.findIndex(card => card.id === parseInt(cardBeignDragged.id));
            dataCards.cards[index].position = color;
            save();
        }

        //cards
        function dragstart(){
            dropzones.forEach( dropzone=>dropzone.classList.add('highlight'));
            this.classList.add('is-dragging');
        }

        function drag(){

        }

        function dragend(){
            dropzones.forEach( dropzone=>dropzone.classList.remove('highlight'));
            this.classList.remove('is-dragging');

            var id = this.id;
            var class_name = "";

            var classList = $(this).attr('class').split(/\s+/);

            $.each(classList, function(index, item) {
                if (item != 'kanbanCard') {
                    class_name = item;
                }
            });


            //Send AJAX To Update Property Data
            console.log(id);
            console.log(class_name);

            $.ajax({
                type:'POST',
                url:"/crm/pipeline-update",
                data:{id:id, sales_status:class_name},
                success:function(data){
                    window.location.reload();
                }
            });

        }

        // Release cards area
        function dragenter(){

        }

        function dragover({target}){
            this.classList.add('over');
            cardBeignDragged = document.querySelector('.is-dragging');
            if(this.id ==="yellow"){
                removeClasses(cardBeignDragged, "yellow");

            }
            else if(this.id ==="green"){
                removeClasses(cardBeignDragged, "green");
            }
            else if(this.id ==="blue"){
                removeClasses(cardBeignDragged, "blue");
            }
            else if(this.id ==="purple"){
                removeClasses(cardBeignDragged, "purple");
            }
            else if(this.id ==="red"){
                removeClasses(cardBeignDragged, "red");
            }

            this.appendChild(cardBeignDragged);
        }

        function dragleave(){

            this.classList.remove('over');
        }

        function drop(){
            this.classList.remove('over');

        }
    </script>



@stop

@stop
