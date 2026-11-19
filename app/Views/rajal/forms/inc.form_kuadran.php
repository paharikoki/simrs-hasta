<table class="table table-bordered table-hover" width="90%">
    <tr align="top center" class="text-center text-sm">
        <td width="30%">Right Hypochondriac Region
       
    </td>
        <td width="30%">Epigastric Region 
      
    </td>
        <td width="30%">Left Hypochondriac Region
       
    </td>
    </tr>
    <tr align="top center" class="text-center text-lg">
        <td width="30%">
        <?php 
           $array_item = ['+'=>'+','&mdash;'=>'-'];
            echo radio_keyval('selatas1',$KUADRAN_1,$array_item,''); 
        ?>
    
    </td>
        <td width="30%">
        <?php 
        
            echo radio_keyval('selatas2',$KUADRAN_2,$array_item,''); 
        ?>
    </td>
        <td width="30%">
        <?php 
         
            echo radio_keyval('selatas3',$KUADRAN_3,$array_item,''); 
        ?>
    </td>
    </tr>
    <tr align="top center" class="text-center text-sm">
        <td>Right Lumbar Region</td>
        <td>Umbilical Region</td>
        <td>Left Lumbar Region</td>
    </tr>
    <tr align="top center" class="text-center text-lg">
        <td width="30%">
        <?php 
          
            echo radio_keyval('seltengah1',$KUADRAN_4,$array_item,''); 
        ?>
    
    </td>
        <td width="30%">
        <?php 
         
            echo radio_keyval('seltengah2',$KUADRAN_5,$array_item,''); 
        ?>
    </td>
        <td width="30%">
        <?php 
          
            echo radio_keyval('seltengah3',$KUADRAN_6,$array_item,''); 
        ?>
    </td>
    </tr>
    <tr align="top center" class="text-center text-sm">
        <td>Right Iliac Region</td>
        <td>Hypogastric Region</td>
        <td>Left Iliac Region</td>
    </tr>
    <tr align="top center" class="text-center text-lg">
        <td width="30%">
        <?php 
          
            echo radio_keyval('selbawah1',$KUADRAN_7,$array_item,''); 
        ?>
    
    </td>
        <td width="30%">
        <?php 
          
            echo radio_keyval('selbawah2',$KUADRAN_8,$array_item,''); 
        ?>
    </td>
        <td width="30%">
        <?php 
          
            echo radio_keyval('selbawah3',$KUADRAN_9,$array_item,''); 
        ?>
    </td>
    </tr>

</table>    